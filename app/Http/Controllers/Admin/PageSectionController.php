<?php

namespace App\Http\Controllers\Admin;

use App\Models\PageSection;
use Illuminate\Http\Request;
use App\Traits\Reorderable;

class PageSectionController extends BaseController
{
    use Reorderable;

    protected function getModelClass(): string { return PageSection::class; }

    public function index()
    {
        $sections = PageSection::orderBy('page')->orderBy('sort_order')->paginate(20);
        return view('admin.cruds.page-sections.index', compact('sections'));
    }

    public function create()
    {
        $pages = ['home', 'about', 'services', 'solutions', 'blog', 'contact'];
        return view('admin.cruds.page-sections.create', compact('pages'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'page' => 'required|string|max:50',
            'key' => 'required|string|max:100|unique:page_sections,key',
            'title_ar' => 'nullable|string|max:500',
            'title_en' => 'nullable|string|max:500',
            'subtitle_ar' => 'nullable|string',
            'subtitle_en' => 'nullable|string',
            'content_ar' => 'nullable|string',
            'content_en' => 'nullable|string',
            'button_text_ar' => 'nullable|string|max:255',
            'button_text_en' => 'nullable|string|max:255',
            'button_url' => 'nullable|string|max:500',
            'badge' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        $section = PageSection::create([
            'page' => $data['page'],
            'key' => $data['key'],
            'title' => ['ar' => $data['title_ar'] ?? '', 'en' => $data['title_en'] ?? ''],
            'subtitle' => ['ar' => $data['subtitle_ar'] ?? '', 'en' => $data['subtitle_en'] ?? ''],
            'content' => ['ar' => $data['content_ar'] ?? '', 'en' => $data['content_en'] ?? ''],
            'button_text' => ['ar' => $data['button_text_ar'] ?? '', 'en' => $data['button_text_en'] ?? ''],
            'button_url' => $data['button_url'] ?? null,
            'badge' => $data['badge'] ?? null,
            'sort_order' => $data['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active', true),
        ]);

        if ($request->hasFile('image')) {
            $section->image = upload_optimized_image($request->file('image'), 'sections');
            $section->save();
        }

        $this->logCreate($section);
        clear_frontend_cache();

        return redirect()->route('admin.page-sections.index')->with('success', __('messages.item_created'));
    }

    public function edit(PageSection $pageSection)
    {
        $pages = ['home', 'about', 'services', 'solutions', 'blog', 'contact'];
        return view('admin.cruds.page-sections.edit', compact('pageSection', 'pages'));
    }

    public function update(Request $request, PageSection $pageSection)
    {
        $data = $request->validate([
            'page' => 'required|string|max:50',
            'key' => 'required|string|max:100|unique:page_sections,key,' . $pageSection->id,
            'title_ar' => 'nullable|string|max:500',
            'title_en' => 'nullable|string|max:500',
            'subtitle_ar' => 'nullable|string',
            'subtitle_en' => 'nullable|string',
            'content_ar' => 'nullable|string',
            'content_en' => 'nullable|string',
            'button_text_ar' => 'nullable|string|max:255',
            'button_text_en' => 'nullable|string|max:255',
            'button_url' => 'nullable|string|max:500',
            'badge' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        $old = $pageSection->toArray();

        $pageSection->update([
            'page' => $data['page'],
            'key' => $data['key'],
            'title' => ['ar' => $data['title_ar'] ?? '', 'en' => $data['title_en'] ?? ''],
            'subtitle' => ['ar' => $data['subtitle_ar'] ?? '', 'en' => $data['subtitle_en'] ?? ''],
            'content' => ['ar' => $data['content_ar'] ?? '', 'en' => $data['content_en'] ?? ''],
            'button_text' => ['ar' => $data['button_text_ar'] ?? '', 'en' => $data['button_text_en'] ?? ''],
            'button_url' => $data['button_url'] ?? null,
            'badge' => $data['badge'] ?? null,
            'sort_order' => $data['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active', $pageSection->is_active),
        ]);

        if ($request->hasFile('image')) {
            if ($pageSection->image) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($pageSection->image);
            }
            $pageSection->image = upload_optimized_image($request->file('image'), 'sections');
            $pageSection->save();
        }

        $this->logUpdate($pageSection, $old);
        clear_frontend_cache();

        return redirect()->route('admin.page-sections.index')->with('success', __('messages.item_updated'));
    }

    public function destroy(PageSection $pageSection)
    {
        if ($pageSection->image) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($pageSection->image);
        }
        $pageSection->delete();
        $this->logDelete($pageSection);
        clear_frontend_cache();
        return redirect()->route('admin.page-sections.index')->with('success', __('messages.item_deleted'));
    }
}
