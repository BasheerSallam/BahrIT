<?php

namespace App\Http\Controllers\Admin;

use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ClientController extends BaseController
{
    use \App\Traits\Reorderable;

    protected function getModelClass(): string { return \App\Models\Client::class; }

    public function index()
    {
        $clients = Client::orderBy('sort_order')->paginate(15);
        return view('admin.cruds.clients.index', compact('clients'));
    }

    public function create()
    {
        return view('admin.cruds.clients.create');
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

        $client = new Client([
            'name' => $data['name'],
            'website' => $data['website'] ?? null,
            'sort_order' => $data['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active', true),
        ]);

        if ($request->hasFile('logo')) {
            $client->logo = upload_optimized_image($request->file('logo'), 'clients');
        }

        $client->save();

        clear_frontend_cache();
        $this->logCreate($client);

        return redirect()->route('admin.clients.index')->with('success', __('messages.item_created'));
    }

    public function edit(Client $client)
    {
        return view('admin.cruds.clients.edit', compact('client'));
    }

    public function update(Request $request, Client $client)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,svg,webp|max:2048',
            'website' => 'nullable|url|max:255',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        $old = $client->toArray();
        $client->name = $data['name'];
        $client->website = $data['website'] ?? null;
        $client->sort_order = $data['sort_order'] ?? 0;
        $client->is_active = $request->boolean('is_active', $client->is_active);

        if ($request->hasFile('logo')) {
            if ($client->logo) {
                Storage::disk('public')->delete($client->logo);
            }
            $client->logo = upload_optimized_image($request->file('logo'), 'clients');
        }

        $client->save();

        clear_frontend_cache();
        $this->logUpdate($client, $old);

        return redirect()->route('admin.clients.index')->with('success', __('messages.item_updated'));
    }

    public function destroy(Client $client)
    {
        if ($client->logo) {
            Storage::disk('public')->delete($client->logo);
        }
        $client->delete();
        clear_frontend_cache();
        $this->logDelete($client);
        return redirect()->route('admin.clients.index')->with('success', __('messages.item_deleted'));
    }
}
