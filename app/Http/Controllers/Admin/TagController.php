<?php

namespace App\Http\Controllers\Admin;

use App\Models\Tag;
use Illuminate\Http\Request;

class TagController extends BaseController
{
    public function index()
    {
        $tags = Tag::orderBy('name')->paginate(15);
        return view('admin.cruds.tags.index', compact('tags'));
    }

    public function create()
    {
        return view('admin.cruds.tags.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:tags',
        ]);

        $tag = Tag::create($data);

        $this->logCreate($tag);

        return redirect()->route('admin.tags.index')->with('success', __('messages.item_created'));
    }

    public function edit(Tag $tag)
    {
        return view('admin.cruds.tags.edit', compact('tag'));
    }

    public function update(Request $request, Tag $tag)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:tags,slug,' . $tag->id,
        ]);

        $old = $tag->toArray();
        $tag->update($data);

        $this->logUpdate($tag, $old);

        return redirect()->route('admin.tags.index')->with('success', __('messages.item_updated'));
    }

    public function destroy(Tag $tag)
    {
        $tag->delete();
        $this->logDelete($tag);
        return redirect()->route('admin.tags.index')->with('success', __('messages.item_deleted'));
    }
}
