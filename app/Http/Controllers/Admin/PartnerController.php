<?php

namespace App\Http\Controllers\Admin;

use App\Models\Partner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PartnerController extends BaseController
{
    use \App\Traits\Reorderable;

    protected function getModelClass(): string { return \App\Models\Partner::class; }

    public function index()
    {
        $partners = Partner::orderBy('sort_order')->paginate(15);
        return view('admin.cruds.partners.index', compact('partners'));
    }

    public function create()
    {
        return view('admin.cruds.partners.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,svg,webp|max:2048',
            'website' => 'nullable|url|max:255',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        $partner = new Partner([
            'name' => $data['name'],
            'website' => $data['website'] ?? null,
            'sort_order' => $data['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active', true),
        ]);

        if ($request->hasFile('logo')) {
            $partner->logo = upload_optimized_image($request->file('logo'), 'partners');
        }

        $partner->save();

        clear_frontend_cache();
        $this->logCreate($partner);

        return redirect()->route('admin.partners.index')->with('success', __('messages.item_created'));
    }

    public function edit(Partner $partner)
    {
        return view('admin.cruds.partners.edit', compact('partner'));
    }

    public function update(Request $request, Partner $partner)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,svg,webp|max:2048',
            'website' => 'nullable|url|max:255',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        $old = $partner->toArray();
        $partner->name = $data['name'];
        $partner->website = $data['website'] ?? null;
        $partner->sort_order = $data['sort_order'] ?? 0;
        $partner->is_active = $request->boolean('is_active', $partner->is_active);

        if ($request->hasFile('logo')) {
            if ($partner->logo) {
                Storage::disk('public')->delete($partner->logo);
            }
            $partner->logo = upload_optimized_image($request->file('logo'), 'partners');
        }

        $partner->save();

        clear_frontend_cache();
        $this->logUpdate($partner, $old);

        return redirect()->route('admin.partners.index')->with('success', __('messages.item_updated'));
    }

    public function destroy(Partner $partner)
    {
        if ($partner->logo) {
            Storage::disk('public')->delete($partner->logo);
        }
        $partner->delete();
        clear_frontend_cache();
        $this->logDelete($partner);
        return redirect()->route('admin.partners.index')->with('success', __('messages.item_deleted'));
    }
}
