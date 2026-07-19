<?php

namespace App\Http\Controllers\Admin;

use App\Models\Service;
use App\Models\Solution;
use App\Models\Client;
use App\Models\Partner;
use App\Models\Project;
use App\Models\Post;
use App\Models\Message;

class DashboardController extends BaseController
{
    public function index()
    {
        $stats = [
            'services' => Service::count(),
            'solutions' => Solution::count(),
            'clients' => Client::count(),
            'partners' => Partner::count(),
            'projects' => Project::count(),
            'posts' => Post::count(),
            'messages' => Message::count(),
            'unread_messages' => Message::where('is_read', false)->count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
