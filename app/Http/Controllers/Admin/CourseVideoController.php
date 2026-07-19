<?php

namespace App\Http\Controllers\Admin;

use App\Models\Course;
use App\Models\Video;
use Illuminate\Http\Request;

class CourseVideoController extends BaseController
{
    protected function getModelClass(): string { return \App\Models\Video::class; }

    public function index(Course $course)
    {
        $videos = $course->videos()->paginate(20);
        return view('admin.cruds.courses.videos.index', compact('course', 'videos'));
    }

    public function create(Course $course)
    {
        return view('admin.cruds.courses.videos.create', compact('course'));
    }

    public function store(Request $request, Course $course)
    {
        $data = $request->validate([
            'title_ar' => 'required|string|max:255',
            'title_en' => 'required|string|max:255',
            'url' => 'required|string|max:500',
            'type' => 'required|in:youtube,vimeo,upload',
            'duration' => 'nullable|string|max:50',
            'recorded_date' => 'nullable|date',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $video = $course->videos()->create([
            'title' => ['ar' => $data['title_ar'], 'en' => $data['title_en']],
            'url' => $data['url'],
            'type' => $data['type'],
            'duration' => $data['duration'] ?? null,
            'recorded_date' => $data['recorded_date'] ?? null,
            'sort_order' => $data['sort_order'] ?? 0,
        ]);

        $this->logCreate($video);

        return redirect()->route('admin.courses.videos.index', $course)->with('success', __('messages.item_created'));
    }

    public function edit(Course $course, Video $video)
    {
        return view('admin.cruds.courses.videos.edit', compact('course', 'video'));
    }

    public function update(Request $request, Course $course, Video $video)
    {
        $data = $request->validate([
            'title_ar' => 'required|string|max:255',
            'title_en' => 'required|string|max:255',
            'url' => 'required|string|max:500',
            'type' => 'required|in:youtube,vimeo,upload',
            'duration' => 'nullable|string|max:50',
            'recorded_date' => 'nullable|date',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $old = $video->toArray();
        $video->update([
            'title' => ['ar' => $data['title_ar'], 'en' => $data['title_en']],
            'url' => $data['url'],
            'type' => $data['type'],
            'duration' => $data['duration'] ?? null,
            'recorded_date' => $data['recorded_date'] ?? null,
            'sort_order' => $data['sort_order'] ?? 0,
        ]);

        $this->logUpdate($video, $old);

        return redirect()->route('admin.courses.videos.index', $course)->with('success', __('messages.item_updated'));
    }

    public function destroy(Course $course, Video $video)
    {
        $video->delete();
        $this->logDelete($video);
        return redirect()->route('admin.courses.videos.index', $course)->with('success', __('messages.item_deleted'));
    }
}
