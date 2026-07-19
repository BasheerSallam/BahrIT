<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Solution;
use Illuminate\Support\Facades\Cache;

class SolutionController extends Controller
{
    public function index()
    {
        $solutions = Cache::remember('solutions.all.' . app()->getLocale(), 3600, fn() =>
            Solution::where('is_active', true)->orderBy('sort_order')->get()
        );
        return view('front.pages.solutions', compact('solutions'));
    }

    public function show($slug)
    {
        $locale = app()->getLocale();
        $otherLocale = $locale === 'ar' ? 'en' : 'ar';

        $solution = Solution::where('is_active', true)
            ->where("slug->{$locale}", $slug)
            ->orWhere("slug->{$otherLocale}", $slug)
            ->first();

        if (!$solution) {
            abort(404);
        }

        return view('front.pages.solution-detail', compact('solution'));
    }
}
