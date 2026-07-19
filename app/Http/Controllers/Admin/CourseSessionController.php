<?php

namespace App\Http\Controllers\Admin;

use App\Models\Course;
use App\Models\CourseSession;
use Illuminate\Http\Request;

class CourseSessionController extends BaseController
{
    protected function getModelClass(): string { return \App\Models\CourseSession::class; }

    public function index(Course $course)
    {
        $sessions = $course->sessions()->paginate(20);
        return view('admin.cruds.courses.sessions.index', compact('course', 'sessions'));
    }

    public function create(Course $course)
    {
        return view('admin.cruds.courses.sessions.create', compact('course'));
    }

    public function store(Request $request, Course $course)
    {
        $data = $request->validate([
            'title_ar' => 'required|string|max:255',
            'title_en' => 'required|string|max:255',
            'date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'required',
            'meeting_url' => 'nullable|url|max:500',
            'recording_url' => 'nullable|url|max:500',
            'attachments' => 'nullable|array',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $session = $course->sessions()->create([
            'title' => ['ar' => $data['title_ar'], 'en' => $data['title_en']],
            'date' => $data['date'],
            'start_time' => $data['start_time'],
            'end_time' => $data['end_time'],
            'meeting_url' => $data['meeting_url'] ?? null,
            'recording_url' => $data['recording_url'] ?? null,
            'attachments' => $data['attachments'] ?? [],
            'sort_order' => $data['sort_order'] ?? 0,
        ]);

        $this->logCreate($session);

        return redirect()->route('admin.courses.sessions.index', $course)->with('success', __('messages.item_created'));
    }

    public function edit(Course $course, CourseSession $session)
    {
        return view('admin.cruds.courses.sessions.edit', compact('course', 'session'));
    }

    public function update(Request $request, Course $course, CourseSession $session)
    {
        $data = $request->validate([
            'title_ar' => 'required|string|max:255',
            'title_en' => 'required|string|max:255',
            'date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'required',
            'meeting_url' => 'nullable|url|max:500',
            'recording_url' => 'nullable|url|max:500',
            'attachments' => 'nullable|array',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $old = $session->toArray();
        $session->update([
            'title' => ['ar' => $data['title_ar'], 'en' => $data['title_en']],
            'date' => $data['date'],
            'start_time' => $data['start_time'],
            'end_time' => $data['end_time'],
            'meeting_url' => $data['meeting_url'] ?? null,
            'recording_url' => $data['recording_url'] ?? null,
            'attachments' => $data['attachments'] ?? [],
            'sort_order' => $data['sort_order'] ?? 0,
        ]);

        $this->logUpdate($session, $old);

        return redirect()->route('admin.courses.sessions.index', $course)->with('success', __('messages.item_updated'));
    }

    public function destroy(Course $course, CourseSession $session)
    {
        $session->delete();
        $this->logDelete($session);
        return redirect()->route('admin.courses.sessions.index', $course)->with('success', __('messages.item_deleted'));
    }
}
