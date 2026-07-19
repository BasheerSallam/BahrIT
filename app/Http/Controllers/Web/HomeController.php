<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\Solution;
use App\Models\Client;
use App\Models\Partner;
use App\Models\Post;
use App\Models\Project;
use Illuminate\Support\Facades\Cache;

class HomeController extends Controller
{
    public function __invoke()
    {
        $ttl = 3600;
        $locale = app()->getLocale();

        $services = Cache::remember("home.services.{$locale}", $ttl, fn() =>
            Service::where('is_active', true)->where('is_featured', true)->orderBy('sort_order')->get()
        );
        $solutions = Cache::remember("home.solutions.{$locale}", $ttl, fn() =>
            Solution::where('is_active', true)->orderBy('sort_order')->get()
        );
        $clients = Cache::remember("home.clients.{$locale}", $ttl, fn() =>
            Client::where('is_active', true)->orderBy('sort_order')->get()
        );
        $partners = Cache::remember("home.partners.{$locale}", $ttl, fn() =>
            Partner::where('is_active', true)->orderBy('sort_order')->get()
        );
        $posts = Cache::remember("home.posts.{$locale}", $ttl, fn() =>
            Post::published()->latest('published_at')->take(3)->get()
        );
        $projects = Cache::remember("home.projects.{$locale}", $ttl, fn() =>
            Project::where('is_active', true)->orderBy('sort_order')->take(3)->get()
        );

        return view('front.pages.home', compact('services', 'solutions', 'clients', 'partners', 'posts', 'projects'));
    }
}
