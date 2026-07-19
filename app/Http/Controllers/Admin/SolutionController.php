<?php

namespace App\Http\Controllers\Admin;

use App\Models\Solution;
use Illuminate\Http\Request;

class SolutionController extends BaseController
{
    use \App\Traits\Reorderable;

    protected function getModelClass(): string { return \App\Models\Solution::class; }

    public function index()
    {
        $solutions = Solution::orderBy('sort_order')->paginate(15);
        return view('admin.cruds.solutions.index', compact('solutions'));
    }

    public function create()
    {
        return view('admin.cruds.solutions.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name_ar' => 'required|string|max:255',
            'name_en' => 'required|string|max:255',
            'description_ar' => 'required|string',
            'description_en' => 'required|string',
            'slug_ar' => 'required|string|max:255',
            'slug_en' => 'required|string|max:255',
            'icon' => 'nullable|string|max:100',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        $solution = Solution::create([
            'name' => ['ar' => $data['name_ar'], 'en' => $data['name_en']],
            'description' => ['ar' => $data['description_ar'], 'en' => $data['description_en']],
            'slug' => ['ar' => $data['slug_ar'], 'en' => $data['slug_en']],
            'icon' => $data['icon'] ?? null,
            'sort_order' => $data['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active', true),
        ]);

        clear_frontend_cache();
        $this->logCreate($solution);

        return redirect()->route('admin.solutions.index')->with('success', __('messages.item_created'));
    }

    public function edit(Solution $solution)
    {
        return view('admin.cruds.solutions.edit', compact('solution'));
    }

    public function update(Request $request, Solution $solution)
    {
        $data = $request->validate([
            'name_ar' => 'required|string|max:255',
            'name_en' => 'required|string|max:255',
            'description_ar' => 'required|string',
            'description_en' => 'required|string',
            'slug_ar' => 'required|string|max:255',
            'slug_en' => 'required|string|max:255',
            'icon' => 'nullable|string|max:100',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        $old = $solution->getOriginal();
        $solution->update([
            'name' => ['ar' => $data['name_ar'], 'en' => $data['name_en']],
            'description' => ['ar' => $data['description_ar'], 'en' => $data['description_en']],
            'slug' => ['ar' => $data['slug_ar'], 'en' => $data['slug_en']],
            'icon' => $data['icon'] ?? null,
            'sort_order' => $data['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active', $solution->is_active),
        ]);

        clear_frontend_cache();
        $this->logUpdate($solution, $old);

        return redirect()->route('admin.solutions.index')->with('success', __('messages.item_updated'));
    }

    public function destroy(Solution $solution)
    {
        $solution->delete();
        clear_frontend_cache();
        $this->logDelete($solution);
        return redirect()->route('admin.solutions.index')->with('success', __('messages.item_deleted'));
    }
}
