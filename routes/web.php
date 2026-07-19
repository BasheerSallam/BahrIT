<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\AboutController;
use App\Http\Controllers\Web\ServiceController;
use App\Http\Controllers\Web\SolutionController;
use App\Http\Controllers\Web\ClientController;
use App\Http\Controllers\Web\PartnerController;
use App\Http\Controllers\Web\ProjectController;
use App\Http\Controllers\Web\BlogController;
use App\Http\Controllers\Web\ContactController;
use App\Http\Controllers\Web\ChatController;
use App\Http\Controllers\Web\CourseController;
use App\Http\Controllers\Web\ParticipantLookupController;
use App\Http\Controllers\Web\CertificateVerifyController;
use App\Http\Controllers\Web\PageController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

Route::get('/', HomeController::class)->name('home');
Route::get('/about', AboutController::class)->name('about');
Route::get('/services', [ServiceController::class, 'index'])->name('services');
Route::get('/services/{slug}', [ServiceController::class, 'show'])->name('services.show');
Route::get('/solutions', [SolutionController::class, 'index'])->name('solutions');
Route::get('/solutions/{slug}', [SolutionController::class, 'show'])->name('solutions.show');
Route::get('/clients', ClientController::class)->name('clients');
Route::get('/partners', PartnerController::class)->name('partners');
Route::get('/projects', [ProjectController::class, 'index'])->name('projects');
Route::get('/projects/{id}', [ProjectController::class, 'show'])->name('projects.show');
Route::get('/blog', [BlogController::class, 'index'])->name('blog');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');
Route::post('/blog/{slug}/comment', [BlogController::class, 'storeComment'])->name('blog.comment')->middleware('throttle:3,60');
Route::get('/contact', [ContactController::class, '__invoke'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
Route::post('/chat', [ChatController::class, 'send'])->name('chat.send')->middleware('throttle:10,1');

Route::get('/courses', [CourseController::class, 'index'])->name('courses');
Route::get('/courses/{id}', [CourseController::class, 'show'])->name('courses.show');
Route::get('/participants', [ParticipantLookupController::class, 'index'])->name('participants.lookup');
Route::post('/participants/search', [ParticipantLookupController::class, 'search'])->name('participants.search');
Route::get('/certificate/verify/{certificateNumber}', [CertificateVerifyController::class, 'verify'])->name('certificates.verify');

Route::get('/privacy', [PageController::class, 'privacy'])->name('privacy');
Route::get('/terms', [PageController::class, 'terms'])->name('terms');
Route::get('/usage', [PageController::class, 'usage'])->name('usage');
Route::get('/cookies', [PageController::class, 'cookies'])->name('cookies');
Route::get('/faq', [PageController::class, 'faq'])->name('faq');

// Sitemap & Robots
Route::get('/sitemap.xml', function () {
    $routes = [
        route('home', ['lang' => 'ar']),
        route('home', ['lang' => 'en']),
        route('about', ['lang' => 'ar']),
        route('about', ['lang' => 'en']),
        route('services', ['lang' => 'ar']),
        route('services', ['lang' => 'en']),
        route('solutions', ['lang' => 'ar']),
        route('solutions', ['lang' => 'en']),
        route('projects', ['lang' => 'ar']),
        route('projects', ['lang' => 'en']),
        route('blog', ['lang' => 'ar']),
        route('blog', ['lang' => 'en']),
        route('contact', ['lang' => 'ar']),
        route('contact', ['lang' => 'en']),
    ];

    $services = \App\Models\Service::where('is_active', true)->get();
    foreach ($services as $s) {
        $routes[] = route('services.show', ['slug' => $s->slug, 'lang' => 'ar']);
        $routes[] = route('services.show', ['slug' => $s->slug, 'lang' => 'en']);
    }

    $solutions = \App\Models\Solution::where('is_active', true)->get();
    foreach ($solutions as $s) {
        $routes[] = route('solutions.show', ['slug' => $s->slug, 'lang' => 'ar']);
        $routes[] = route('solutions.show', ['slug' => $s->slug, 'lang' => 'en']);
    }

    $projects = \App\Models\Project::where('is_active', true)->get();
    foreach ($projects as $p) {
        $routes[] = route('projects.show', ['id' => $p->id, 'lang' => 'ar']);
        $routes[] = route('projects.show', ['id' => $p->id, 'lang' => 'en']);
    }

    $posts = \App\Models\Post::published()->get();
    foreach ($posts as $post) {
        $routes[] = route('blog.show', ['slug' => $post->slug, 'lang' => 'ar']);
        $routes[] = route('blog.show', ['slug' => $post->slug, 'lang' => 'en']);
    }

    $courses = \App\Models\Course::where('is_active', true)->where('is_archived', false)->get();
    foreach ($courses as $course) {
        $routes[] = route('courses.show', ['id' => $course->id, 'lang' => 'ar']);
        $routes[] = route('courses.show', ['id' => $course->id, 'lang' => 'en']);
    }

    $xml = '<?xml version="1.0" encoding="UTF-8"?>';
    $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
    foreach (array_unique($routes) as $url) {
        $xml .= '<url><loc>' . htmlspecialchars($url) . '</loc></url>';
    }
    $xml .= '</urlset>';

    return response($xml, 200, ['Content-Type' => 'application/xml']);
})->name('sitemap');

Route::get('/robots.txt', function () {
    $content = "User-agent: *\nAllow: /\n\nSitemap: " . url('/sitemap.xml');
    return response($content, 200, ['Content-Type' => 'text/plain']);
})->name('robots');

Route::middleware('auth')->group(function () {
    Route::redirect('/dashboard', '/admin/dashboard')->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
