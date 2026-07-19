<?php

namespace App\Http\Controllers\Admin;

use App\Models\Comment;

class CommentController extends BaseController
{
    public function index()
    {
        $comments = Comment::with('post')->orderBy('created_at', 'desc')->paginate(20);
        return view('admin.cruds.comments.index', compact('comments'));
    }

    public function approve(Comment $comment)
    {
        $comment->update(['is_approved' => true]);
        $this->logCustom('approve', "Approved comment #{$comment->id}");
        return redirect()->route('admin.comments.index')->with('success', __('messages.comment_approved'));
    }

    public function destroy(Comment $comment)
    {
        $comment->delete();
        $this->logDelete($comment);
        return redirect()->route('admin.comments.index')->with('success', __('messages.item_deleted'));
    }
}
