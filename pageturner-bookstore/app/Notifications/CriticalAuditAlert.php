<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CriticalAuditAlert extends Notification
{
    use Queueable;

    protected $audit;

    /**
     * Create a new notification instance.
     */
    public function __construct($audit)
    {
        $this->audit = $audit;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $model = class_basename($this->audit->auditable_type);
        $user = $this->audit->user ? $this->audit->user->name : 'System';

        return (new MailMessage)
            ->subject("Critical Audit Alert: {$model} {$this->audit->event}")
            ->line("A critical audit event has occurred:")
            ->line("**Model:** {$model} (ID: {$this->audit->auditable_id})")
            ->line("**Event:** {$this->audit->event}")
            ->line("**User:** {$user}")
            ->line("**Time:** {$this->audit->created_at->format('Y-m-d H:i:s')}")
            ->line("**IP Address:** {$this->audit->ip_address}")
            ->action('View Audit Logs', route('admin.audits.index'))
            ->line('Please review this activity immediately.');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
