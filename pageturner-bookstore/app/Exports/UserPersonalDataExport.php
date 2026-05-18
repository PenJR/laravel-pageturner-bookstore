<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class UserPersonalDataExport implements WithMultipleSheets
{
    protected $userId;

    public function __construct($userId)
    {
        $this->userId = $userId;
    }

    public function sheets(): array
    {
        $user = User::with(['orders.orderItems.book', 'reviews.book'])->findOrFail($this->userId);

        return [
            'Profile' => new class($user) implements FromArray {
                private $user;
                public function __construct($user) { $this->user = $user; }
                public function array(): array {
                    return [
                        ['Field', 'Value'],
                        ['ID', $this->user->id],
                        ['Name', $this->user->name],
                        ['Email', $this->user->email],
                        ['Role', $this->user->role],
                        ['Email Verified', $this->user->email_verified_at ? 'Yes' : 'No'],
                        ['Two Factor Enabled', $this->user->two_factor_enabled ? 'Yes' : 'No'],
                        ['Created At', $this->user->created_at->format('Y-m-d H:i:s')],
                        ['Updated At', $this->user->updated_at->format('Y-m-d H:i:s')],
                    ];
                }
            },
            'Orders' => new class($user->orders) implements FromArray {
                private $orders;
                public function __construct($orders) { $this->orders = $orders; }
                public function array(): array {
                    $data = [['Order ID', 'Total Amount', 'Status', 'Created At']];
                    foreach ($this->orders as $order) {
                        $data[] = [
                            $order->id,
                            $order->total_amount,
                            $order->status,
                            $order->created_at->format('Y-m-d H:i:s'),
                        ];
                    }
                    return $data;
                }
            },
            'Order Items' => new class($user->orders) implements FromArray {
                private $orders;
                public function __construct($orders) { $this->orders = $orders; }
                public function array(): array {
                    $data = [['Order ID', 'Book Title', 'Quantity', 'Unit Price', 'Total']];
                    foreach ($this->orders as $order) {
                        foreach ($order->orderItems as $item) {
                            $data[] = [
                                $order->id,
                                $item->book->title ?? 'Unknown',
                                $item->quantity,
                                $item->unit_price,
                                $item->quantity * $item->unit_price,
                            ];
                        }
                    }
                    return $data;
                }
            },
            'Reviews' => new class($user->reviews) implements FromArray {
                private $reviews;
                public function __construct($reviews) { $this->reviews = $reviews; }
                public function array(): array {
                    $data = [['Book Title', 'Rating', 'Comment', 'Created At']];
                    foreach ($this->reviews as $review) {
                        $data[] = [
                            $review->book->title ?? 'Unknown',
                            $review->rating,
                            $review->comment,
                            $review->created_at->format('Y-m-d H:i:s'),
                        ];
                    }
                    return $data;
                }
            },
        ];
    }
}