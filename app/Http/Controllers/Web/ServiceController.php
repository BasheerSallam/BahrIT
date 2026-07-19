<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Support\Facades\Cache;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Cache::remember('services.all.' . app()->getLocale(), 3600, fn() =>
            Service::where('is_active', true)->orderBy('sort_order')->get()
        );
        return view('front.pages.services', compact('services'));
    }

    public function show($slug)
    {
        $locale = app()->getLocale();
        $otherLocale = $locale === 'ar' ? 'en' : 'ar';

        $service = Service::where('is_active', true)
            ->where("slug->{$locale}", $slug)
            ->orWhere("slug->{$otherLocale}", $slug)
            ->first();

        if (!$service) {
            abort(404);
        }

        return view('front.pages.service-detail', compact('service'));
    }
}
