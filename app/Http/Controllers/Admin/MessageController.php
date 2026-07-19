<?php

namespace App\Http\Controllers\Admin;

use App\Models\Message;

class MessageController extends BaseController
{
    public function index()
    {
        $messages = Message::orderBy('created_at', 'desc')->paginate(15);
        return view('admin.cruds.messages.index', compact('messages'));
    }

    public function show(Message $message)
    {
        return view('admin.cruds.messages.show', compact('message'));
    }

    public function markAsRead(Message $message)
    {
        $message->update(['is_read' => true]);
        $this->logCustom('mark_read', "Marked message #{$message->id} as read");
        return redirect()->route('admin.messages.index')->with('success', __('messages.mark_read'));
    }

    public function destroy(Message $message)
    {
        $message->delete();
        $this->logDelete($message);
        return redirect()->route('admin.messages.index')->with('success', __('messages.item_deleted'));
    }
}
