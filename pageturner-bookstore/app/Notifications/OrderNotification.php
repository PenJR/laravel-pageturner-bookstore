<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderNotification extends Notification
{
    use Queueable;

    public $order;
    public $type; // e.g. placed, status_updated

    public function __construct(Order $order, string $type = 'placed')
    {
        $this->order = $order;
        $this->type = $type;
    }

    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable)
    {
        $mail = new MailMessage;

        if ($this->type === 'placed') {
            $mail->subject('Order Placed #' . $this->order->id)
                 ->line('Your order has been successfully placed.')
                 ->action('View Order', url("/orders/{$this->order->id}"));
        } elseif ($this->type === 'status_updated') {
            $mail->subject('Order #' . $this->order->id . ' status updated')
                 ->line('The status of your order is now: ' . ucfirst($this->order->status))
                 ->action('View Order', url("/orders/{$this->order->id}"));
        } else {
            $mail->subject('Order Notification')
                 ->line('There is an update on order #' . $this->order->id);
        }

        return $mail;
    }

    public function toArray($notifiable)
    {
        return [
            'order_id' => $this->order->id,
            'type' => $this->type,
            'status' => $this->order->status,
        ];
    }
}
