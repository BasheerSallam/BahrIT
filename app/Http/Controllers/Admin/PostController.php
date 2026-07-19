<?php

namespace App\Http\Controllers\Admin;

use App\Models\Post;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PostController extends BaseController
{
    public function index()
    {
        $posts = Post::with('category')->orderBy('created_at', 'desc')->paginate(15);
        return view('admin.cruds.posts.index', compact('posts'));
    }

    public function create()
    {
        $locale = app()->getLocale();
        $categories = Category::orderBy("name->{$locale}")->get();
        $tags = Tag::orderBy('name')->get();
        return view('admin.cruds.posts.create', compact('categories', 'tags'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title_ar' => 'required|string|max:255',
            'title_en' => 'required|string|max:255',
            'slug_ar' => 'required|string|max:255',
            'slug_en' => 'required|string|max:255',
            'excerpt_ar' => 'nullable|string',
            'excerpt_en' => 'nullable|string',
            'content_ar' => 'required|string',
            'content_en' => 'required|string',
            'category_id' => 'nullable|exists:categories,id',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,svg,webp|max:3072',
            'meta_title_ar' => 'nullable|string|max:255',
            'meta_title_en' => 'nullable|string|max:255',
            'meta_description_ar' => 'nullable|string|max:500',
            'meta_description_en' => 'nullable|string|max:500',
            'status' => 'required|in:published,draft',
            'published_at' => 'nullable|date',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id',
        ]);

        $post = new Post([
            'title' => ['ar' => $data['title_ar'], 'en' => $data['title_en']],
            'slug' => ['ar' => $data['slug_ar'], 'en' => $data['slug_en']],
            'excerpt' => ['ar' => $data['excerpt_ar'] ?? '', 'en' => $data['excerpt_en'] ?? ''],
            'content' => ['ar' => $data['content_ar'], 'en' => $data['content_en']],
            'category_id' => $data['category_id'] ?? null,
            'meta_title' => ['ar' => $data['meta_title_ar'] ?? '', 'en' => $data['meta_title_en'] ?? ''],
            'meta_description' => ['ar' => $data['meta_description_ar'] ?? '', 'en' => $data['meta_description_en'] ?? ''],
            'status' => $data['status'],
            'published_at' => $data['published_at'] ?? now(),
        ]);

        if ($request->hasFile('featured_image')) {
            $post->featured_image = upload_optimized_image($request->file('featured_image'), 'posts');
        }

        $post->save();

        if (!empty($data['tags'])) {
            $post->tags()->attach($data['tags']);
        }

        clear_frontend_cache();
        $this->logCreate($post);

        return redirect()->route('admin.posts.index')->with('success', __('messages.item_created'));
    }

    public function edit(Post $post)
    {
        $post->load('tags');
        $locale = app()->getLocale();
        $categories = Category::orderBy("name->{$locale}")->get();
        $tags = Tag::orderBy('name')->get();
        return view('admin.cruds.posts.edit', compact('post', 'categories', 'tags'));
    }

    public function update(Request $request, Post $post)
    {
        $data = $request->validate([
            'title_ar' => 'required|string|max:255',
            'title_en' => 'required|string|max:255',
            'slug_ar' => 'required|string|max:255',
            'slug_en' => 'required|string|max:255',
            'excerpt_ar' => 'nullable|string',
            'excerpt_en' => 'nullable|string',
            'content_ar' => 'required|string',
            'content_en' => 'required|string',
            'category_id' => 'nullable|exists:categories,id',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,svg,webp|max:3072',
            'meta_title_ar' => 'nullable|string|max:255',
            'meta_title_en' => 'nullable|string|max:255',
            'meta_description_ar' => 'nullable|string|max:500',
            'meta_description_en' => 'nullable|string|max:500',
            'status' => 'required|in:published,draft',
            'published_at' => 'nullable|date',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id',
        ]);

        $old = $post->toArray();
        $post->title = ['ar' => $data['title_ar'], 'en' => $data['title_en']];
        $post->slug = ['ar' => $data['slug_ar'], 'en' => $data['slug_en']];
        $post->excerpt = ['ar' => $data['excerpt_ar'] ?? '', 'en' => $data['excerpt_en'] ?? ''];
        $post->content = ['ar' => $data['content_ar'], 'en' => $data['content_en']];
        $post->category_id = $data['category_id'] ?? null;
        $post->meta_title = ['ar' => $data['meta_title_ar'] ?? '', 'en' => $data['meta_title_en'] ?? ''];
        $post->meta_description = ['ar' => $data['meta_description_ar'] ?? '', 'en' => $data['meta_description_en'] ?? ''];
        $post->status = $data['status'];
        $post->published_at = $data['published_at'] ?? $post->published_at;

        if ($request->hasFile('featured_image')) {
            if ($post->featured_image) {
                Storage::disk('public')->delete($post->featured_image);
            }
            $post->featured_image = upload_optimized_image($request->file('featured_image'), 'posts');
        }

        $post->save();

        $post->tags()->sync($data['tags'] ?? []);

        clear_frontend_cache();
        $this->logUpdate($post, $old);

        return redirect()->route('admin.posts.index')->with('success', __('messages.item_updated'));
    }

    public function destroy(Post $post)
    {
        if ($post->featured_image) {
            Storage::disk('public')->delete($post->featured_image);
        }
        $post->delete();
        clear_frontend_cache();
        $this->logDelete($post);
        return redirect()->route('admin.posts.index')->with('success', __('messages.item_deleted'));
    }
}
