<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Course;

class CourseController extends Controller
{
    public function index()
    {
        $query = Course::where('is_active', true)->where('is_archived', false);

        if ($status = request('status')) {
            $allowedStatuses = ['upcoming', 'in_progress', 'completed'];
            if (in_array($status, $allowedStatuses)) {
                $query->where('status', $status);
            }
        }

        $allowedSorts = ['start_date', 'end_date', 'created_at', 'sort_order', 'hours'];
        $sort = request('sort', 'start_date');
        $order = request('order', 'asc');

        if (!in_array($sort, $allowedSorts)) {
            $sort = 'start_date';
        }
        if (!in_array($order, ['asc', 'desc'])) {
            $order = 'asc';
        }

        $query->orderBy($sort, $order);

        $courses = $query->withCount('sessions')->paginate(12);
        $statuses = ['upcoming', 'in_progress', 'completed'];

        return view('front.pages.courses', compact('courses', 'statuses'));
    }

    public function show($id)
    {
        $course = Course::with(['sessions', 'videos'])
            ->where('id', $id)
            ->where('is_active', true)
            ->where('is_archived', false)
            ->firstOrFail();

        return view('front.pages.course-detail', compact('course'));
    }
}
