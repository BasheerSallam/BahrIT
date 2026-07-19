<?php

namespace App\Http\Controllers\Admin;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CourseController extends BaseController
{
    use \App\Traits\Reorderable;

    protected function getModelClass(): string { return \App\Models\Course::class; }

    public function index()
    {
        $courses = Course::orderBy('sort_order')->paginate(15);
        return view('admin.cruds.courses.index', compact('courses'));
    }

    public function create()
    {
        return view('admin.cruds.courses.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title_ar' => 'required|string|max:255',
            'title_en' => 'required|string|max:255',
            'short_description_ar' => 'required|string',
            'short_description_en' => 'required|string',
            'full_description_ar' => 'required|string',
            'full_description_en' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'trainer_ar' => 'required|string|max:255',
            'trainer_en' => 'required|string|max:255',
            'hours' => 'required|integer|min:1',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'registration_url' => 'nullable|url|max:500',
            'workshop_url' => 'nullable|url|max:500',
            'status' => 'required|in:upcoming,in_progress,completed',
            'target_audience_ar' => 'nullable|string',
            'target_audience_en' => 'nullable|string',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
            'is_archived' => 'boolean',
        ]);

        $course = new Course([
            'title' => ['ar' => $data['title_ar'], 'en' => $data['title_en']],
            'short_description' => ['ar' => $data['short_description_ar'], 'en' => $data['short_description_en']],
            'full_description' => ['ar' => $data['full_description_ar'], 'en' => $data['full_description_en']],
            'trainer' => ['ar' => $data['trainer_ar'], 'en' => $data['trainer_en']],
            'hours' => $data['hours'],
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'],
            'registration_url' => $data['registration_url'] ?? null,
            'workshop_url' => $data['workshop_url'] ?? null,
            'status' => $data['status'],
            'target_audience' => ['ar' => $data['target_audience_ar'] ?? '', 'en' => $data['target_audience_en'] ?? ''],
            'sort_order' => $data['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active', true),
            'is_archived' => $request->boolean('is_archived', false),
        ]);

        if ($request->hasFile('image')) {
            $course->image = upload_optimized_image($request->file('image'), 'courses');
        }

        $course->save();

        clear_frontend_cache();
        $this->logCreate($course);

        return redirect()->route('admin.courses.index')->with('success', __('messages.item_created'));
    }

    public function edit(Course $course)
    {
        return view('admin.cruds.courses.edit', compact('course'));
    }

    public function update(Request $request, Course $course)
    {
        $data = $request->validate([
            'title_ar' => 'required|string|max:255',
            'title_en' => 'required|string|max:255',
            'short_description_ar' => 'required|string',
            'short_description_en' => 'required|string',
            'full_description_ar' => 'required|string',
            'full_description_en' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'trainer_ar' => 'required|string|max:255',
            'trainer_en' => 'required|string|max:255',
            'hours' => 'required|integer|min:1',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'registration_url' => 'nullable|url|max:500',
            'workshop_url' => 'nullable|url|max:500',
            'status' => 'required|in:upcoming,in_progress,completed',
            'target_audience_ar' => 'nullable|string',
            'target_audience_en' => 'nullable|string',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
            'is_archived' => 'boolean',
        ]);

        $old = $course->toArray();
        $course->title = ['ar' => $data['title_ar'], 'en' => $data['title_en']];
        $course->short_description = ['ar' => $data['short_description_ar'], 'en' => $data['short_description_en']];
        $course->full_description = ['ar' => $data['full_description_ar'], 'en' => $data['full_description_en']];
        $course->trainer = ['ar' => $data['trainer_ar'], 'en' => $data['trainer_en']];
        $course->hours = $data['hours'];
        $course->start_date = $data['start_date'];
        $course->end_date = $data['end_date'];
        $course->registration_url = $data['registration_url'] ?? null;
        $course->workshop_url = $data['workshop_url'] ?? null;
        $course->status = $data['status'];
        $course->target_audience = ['ar' => $data['target_audience_ar'] ?? '', 'en' => $data['target_audience_en'] ?? ''];
        $course->sort_order = $data['sort_order'] ?? 0;
        $course->is_active = $request->boolean('is_active', $course->is_active);
        $course->is_archived = $request->boolean('is_archived', $course->is_archived);

        if ($request->hasFile('image')) {
            if ($course->image) {
                Storage::disk('public')->delete($course->image);
            }
            $course->image = upload_optimized_image($request->file('image'), 'courses');
        }

        $course->save();

        clear_frontend_cache();
        $this->logUpdate($course, $old);

        return redirect()->route('admin.courses.index')->with('success', __('messages.item_updated'));
    }

    public function destroy(Course $course)
    {
        if ($course->image) {
            Storage::disk('public')->delete($course->image);
        }
        $course->delete();
        clear_frontend_cache();
        $this->logDelete($course);
        return redirect()->route('admin.courses.index')->with('success', __('messages.item_deleted'));
    }
}
