<?php

namespace App\Notifications;

use App\Models\Review;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ReviewNotification extends Notification
{
    use Queueable;

    public $review;

    public function __construct(Review $review)
    {
        $this->review = $review;
    }

    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
                    ->subject('New Book Review Submitted')
                    ->line("{$this->review->user->name} has reviewed \"{$this->review->book->title}\".")
                    ->action('View Review', url("/books/{$this->review->book->id}"));
    }

    public function toArray($notifiable)
    {
        return [
            'review_id' => $this->review->id,
            'book_id' => $this->review->book_id,
            'rating' => $this->review->rating,
        ];
    }
}
