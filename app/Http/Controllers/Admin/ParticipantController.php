<?php

namespace App\Http\Controllers\Admin;

use App\Models\Participant;
use Illuminate\Http\Request;

class ParticipantController extends BaseController
{
    protected function getModelClass(): string { return \App\Models\Participant::class; }

    public function index()
    {
        $participants = Participant::withCount('courses')->orderBy('created_at', 'desc')->paginate(15);
        return view('admin.cruds.participants.index', compact('participants'));
    }

    public function create()
    {
        return view('admin.cruds.participants.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:50',
            'email' => 'nullable|email|max:255',
        ]);

        $participant = Participant::create($data);
        $this->logCreate($participant);

        return redirect()->route('admin.participants.index')->with('success', __('messages.item_created'));
    }

    public function edit(Participant $participant)
    {
        return view('admin.cruds.participants.edit', compact('participant'));
    }

    public function update(Request $request, Participant $participant)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:50',
            'email' => 'nullable|email|max:255',
        ]);

        $old = $participant->toArray();
        $participant->update($data);
        $this->logUpdate($participant, $old);

        return redirect()->route('admin.participants.index')->with('success', __('messages.item_updated'));
    }

    public function destroy(Participant $participant)
    {
        $participant->delete();
        $this->logDelete($participant);
        return redirect()->route('admin.participants.index')->with('success', __('messages.item_deleted'));
    }
}
