<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Project;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::where('is_active', true)->orderBy('sort_order')->paginate(9);
        return view('front.pages.projects', compact('projects'));
    }

    public function show($id)
    {
        $project = Project::where('is_active', true)->where('id', $id)->firstOrFail();

        return view('front.pages.project', compact('project'));
    }
}
