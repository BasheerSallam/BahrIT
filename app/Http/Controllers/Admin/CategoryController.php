<?php

namespace App\Http\Controllers\Admin;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends BaseController
{
    use \App\Traits\Reorderable;

    protected function getModelClass(): string { return \App\Models\Category::class; }

    public function index()
    {
        $categories = Category::orderBy('sort_order')->paginate(15);
        return view('admin.cruds.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.cruds.categories.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name_ar' => 'required|string|max:255',
            'name_en' => 'required|string|max:255',
            'slug_ar' => 'required|string|max:255',
            'slug_en' => 'required|string|max:255',
            'description' => 'nullable|string',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        $category = Category::create([
            'name' => ['ar' => $data['name_ar'], 'en' => $data['name_en']],
            'slug' => ['ar' => $data['slug_ar'], 'en' => $data['slug_en']],
            'description' => $data['description'] ?? null,
            'sort_order' => $data['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active', true),
        ]);

        $this->logCreate($category);

        return redirect()->route('admin.categories.index')->with('success', __('messages.item_created'));
    }

    public function edit(Category $category)
    {
        return view('admin.cruds.categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $data = $request->validate([
            'name_ar' => 'required|string|max:255',
            'name_en' => 'required|string|max:255',
            'slug_ar' => 'required|string|max:255',
            'slug_en' => 'required|string|max:255',
            'description' => 'nullable|string',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        $old = $category->toArray();
        $category->update([
            'name' => ['ar' => $data['name_ar'], 'en' => $data['name_en']],
            'slug' => ['ar' => $data['slug_ar'], 'en' => $data['slug_en']],
            'description' => $data['description'] ?? null,
            'sort_order' => $data['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active', $category->is_active),
        ]);

        $this->logUpdate($category, $old);

        return redirect()->route('admin.categories.index')->with('success', __('messages.item_updated'));
    }

    public function destroy(Category $category)
    {
        $category->delete();
        $this->logDelete($category);
        return redirect()->route('admin.categories.index')->with('success', __('messages.item_deleted'));
    }
}
