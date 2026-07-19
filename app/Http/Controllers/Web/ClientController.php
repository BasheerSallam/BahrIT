<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Client;

class ClientController extends Controller
{
    public function __invoke()
    {
        $clients = Client::where('is_active', true)->orderBy('sort_order')->get();
        return view('front.pages.clients', compact('clients'));
    }
}
