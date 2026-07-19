<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;

class PageController extends Controller
{
    public function privacy()
    {
        return view('front.pages.privacy');
    }

    public function terms()
    {
        return view('front.pages.terms');
    }

    public function usage()
    {
        return view('front.pages.usage');
    }

    public function cookies()
    {
        return view('front.pages.cookies');
    }

    public function faq()
    {
        return view('front.pages.faq');
    }
}
