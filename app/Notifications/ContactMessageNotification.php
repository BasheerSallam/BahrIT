<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ContactMessageNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public string $name,
        public string $email,
        public string $subject,
        public string $message,
        public ?string $service = null
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $mail = (new MailMessage)
            ->subject(__('messages.contact_subject') . ': ' . $this->subject)
            ->greeting(__('messages.contact_title'))
            ->line(__('messages.contact_name') . ': ' . $this->name)
            ->line(__('messages.contact_email') . ': ' . $this->email)
            ->line(__('messages.contact_subject') . ': ' . $this->subject);

        if ($this->service) {
            $mail->line(__('messages.contact_service') . ': ' . $this->service);
        }

        $mail->line(__('messages.contact_message') . ':')
            ->line($this->message);

        return $mail;
    }

    public function toArray(object $notifiable): array
    {
        return [
            'name' => $this->name,
            'email' => $this->email,
            'subject' => $this->subject,
        ];
    }
}
