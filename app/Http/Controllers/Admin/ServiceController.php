<?php

namespace App\Http\Controllers\Admin;

use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ServiceController extends BaseController
{
    use \App\Traits\Reorderable;

    protected function getModelClass(): string { return \App\Models\Service::class; }


    public function index()
    {
        $services = Service::orderBy('sort_order')->paginate(15);
        return view('admin.cruds.services.index', compact('services'));
    }

    public function create()
    {
        return view('admin.cruds.services.create');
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
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,svg,webp|max:3072',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
        ]);

        $service = Service::create([
            'name' => ['ar' => $data['name_ar'], 'en' => $data['name_en']],
            'description' => ['ar' => $data['description_ar'], 'en' => $data['description_en']],
            'slug' => ['ar' => $data['slug_ar'], 'en' => $data['slug_en']],
            'icon' => $data['icon'] ?? null,
            'sort_order' => $data['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active', true),
            'is_featured' => $request->boolean('is_featured', false),
        ]);

        if ($request->hasFile('featured_image')) {
            $service->featured_image = upload_optimized_image($request->file('featured_image'), 'services');
            $service->save();
        }

        clear_frontend_cache();
        $this->logCreate($service);

        return redirect()->route('admin.services.index')->with('success', __('messages.item_created'));
    }

    public function edit(Service $service)
    {
        return view('admin.cruds.services.edit', compact('service'));
    }

    public function update(Request $request, Service $service)
    {
        $data = $request->validate([
            'name_ar' => 'required|string|max:255',
            'name_en' => 'required|string|max:255',
            'description_ar' => 'required|string',
            'description_en' => 'required|string',
            'slug_ar' => 'required|string|max:255',
            'slug_en' => 'required|string|max:255',
            'icon' => 'nullable|string|max:100',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,svg,webp|max:3072',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
        ]);

        $old = $service->toArray();
        $service->name = ['ar' => $data['name_ar'], 'en' => $data['name_en']];
        $service->description = ['ar' => $data['description_ar'], 'en' => $data['description_en']];
        $service->slug = ['ar' => $data['slug_ar'], 'en' => $data['slug_en']];
        $service->icon = $data['icon'] ?? null;
        $service->sort_order = $data['sort_order'] ?? 0;
        $service->is_active = $request->boolean('is_active', $service->is_active);
        $service->is_featured = $request->boolean('is_featured', $service->is_featured);

        if ($request->hasFile('featured_image')) {
            if ($service->featured_image) {
                Storage::disk('public')->delete($service->featured_image);
            }
            $service->featured_image = upload_optimized_image($request->file('featured_image'), 'services');
        }

        $service->save();

        clear_frontend_cache();
        $this->logUpdate($service, $old);

        return redirect()->route('admin.services.index')->with('success', __('messages.item_updated'));
    }

    public function destroy(Service $service)
    {
        if ($service->featured_image) {
            Storage::disk('public')->delete($service->featured_image);
        }
        $service->delete();
        clear_frontend_cache();
        $this->logDelete($service);
        return redirect()->route('admin.services.index')->with('success', __('messages.item_deleted'));
    }
}
