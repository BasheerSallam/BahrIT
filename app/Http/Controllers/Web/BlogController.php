<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\Post;
use App\Models\Category;
use App\Models\Setting;
use App\Notifications\NewCommentNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Notification;

class BlogController extends Controller
{
    public function index()
    {
        $locale = app()->getLocale();
        $categorySlug = request()->query('category');

        $categories = Cache::remember("blog.categories.{$locale}", 3600, fn() =>
            Category::where('is_active', true)->withCount('posts')->get()
        );

        $query = Post::published()->latest('published_at');

        if ($categorySlug) {
            $category = $categories->first(function ($c) use ($categorySlug) {
                $translations = $c->getTranslations('slug');
                return in_array($categorySlug, array_values($translations));
            });
            if ($category) {
                $query->where('category_id', $category->id);
            }
        }

        $posts = $query->paginate(9);
        return view('front.pages.blog', compact('posts', 'categories'));
    }

    public function show($slug)
    {
        $locale = app()->getLocale();
        $otherLocale = $locale === 'ar' ? 'en' : 'ar';

        $post = Post::published()
            ->where("slug->{$locale}", $slug)
            ->orWhere("slug->{$otherLocale}", $slug)
            ->first();

        if (!$post) {
            abort(404);
        }

        $post->load(['approvedComments' => function ($q) {
            $q->with('replies')->orderBy('created_at', 'asc');
        }]);

        $categories = Category::where('is_active', true)->get();
        return view('front.pages.post', compact('post', 'categories'));
    }

    public function storeComment(Request $request, $slug)
    {
        $locale = app()->getLocale();
        $otherLocale = $locale === 'ar' ? 'en' : 'ar';

        $post = Post::published()
            ->where("slug->{$locale}", $slug)
            ->orWhere("slug->{$otherLocale}", $slug)
            ->first();

        if (!$post) {
            abort(404);
        }

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'body' => 'required|string|max:2000',
            'parent_id' => 'nullable|exists:comments,id',
        ]);

        if (!empty($request->website)) {
            return back()->with('error', __('messages.recaptcha_failed'));
        }

        $comment = Comment::create([
            'post_id' => $post->id,
            'name' => $data['name'],
            'email' => $data['email'],
            'body' => $data['body'],
            'parent_id' => $data['parent_id'] ?? null,
            'is_approved' => false,
        ]);

        $adminEmail = Setting::get('email', config('mail.from.address'));
        Notification::route('mail', $adminEmail)
            ->notify(new NewCommentNotification($comment));

        return redirect()->route('blog.show', ['slug' => $slug, 'lang' => $locale])
            ->with('success', __('messages.comment_success'));
    }
}
