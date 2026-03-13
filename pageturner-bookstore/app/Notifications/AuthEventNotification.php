<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AuthEventNotification extends Notification
{
    use Queueable;

    public $event;
    public $message;

    /**
     * Create a new notification instance.
     */
    public function __construct(string $event, string $message)
    {
        $this->event = $event;
        $this->message = $message;
    }

    /**
     * Get the notification's delivery channels.
     */
    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail($notifiable)
    {
        return (new MailMessage)
                    ->subject("Account activity: {$this->event}")
                    ->line($this->message);
    }

    /**
     * Get the array representation of the notification for database storage.
     */
    public function toArray($notifiable)
    {
        return [
            'event' => $this->event,
            'message' => $this->message,
        ];
    }
}
