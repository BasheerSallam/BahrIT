<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Partner;

class PartnerController extends Controller
{
    public function __invoke()
    {
        $partners = Partner::where('is_active', true)->orderBy('sort_order')->get();
        return view('front.pages.partners', compact('partners'));
    }
}
