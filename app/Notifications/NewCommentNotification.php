<?php

namespace App\Notifications;

use App\Models\Comment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewCommentNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Comment $comment
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject(__('messages.comment_notification_subject'))
            ->greeting(__('messages.contact_title'))
            ->line(__('messages.comment_notification_body', ['name' => $this->comment->name]))
            ->line($this->comment->body)
            ->action(__('messages.dashboard_comments'), route('admin.comments.index'));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'comment_id' => $this->comment->id,
            'name' => $this->comment->name,
            'email' => $this->comment->email,
        ];
    }
}
