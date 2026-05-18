<?php

namespace App\Exports;

use App\Models\Order;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class OrdersExport implements FromQuery, WithHeadings, WithMapping
{
    protected $filters;
    protected $columns;

    public function __construct($filters = [], $columns = [])
    {
        $this->filters = $filters;
        $this->columns = $columns ?: ['id', 'user_name', 'book_titles', 'total_amount', 'status', 'created_at'];
    }

    public function query()
    {
        $query = Order::with(['user', 'orderItems.book']);

        // Apply filters
        if (!empty($this->filters['status'])) {
            $query->where('status', $this->filters['status']);
        }

        if (!empty($this->filters['date_from'])) {
            $query->where('created_at', '>=', $this->filters['date_from']);
        }

        if (!empty($this->filters['date_to'])) {
            $query->where('created_at', '<=', $this->filters['date_to']);
        }

        if (!empty($this->filters['customer'])) {
            $query->where('user_id', $this->filters['customer']);
        }

        return $query;
    }

    public function headings(): array
    {
        $headings = [];
        foreach ($this->columns as $column) {
            $headings[] = ucfirst(str_replace('_', ' ', $column));
        }
        return $headings;
    }

    public function map($order): array
    {
        $row = [];
        foreach ($this->columns as $column) {
            switch ($column) {
                case 'id':
                    $row[] = $order->id;
                    break;
                case 'user_name':
                    $row[] = $order->user->name ?? '';
                    break;
                case 'total_amount':
                    $row[] = $order->total_amount;
                    break;
                case 'book_titles':
                    $row[] = $order->orderItems
                        ->map(fn ($item) => $item->book->title ?? null)
                        ->filter()
                        ->unique()
                        ->implode(', ');
                    break;
                case 'status':
                    $row[] = ucfirst($order->status);
                    break;
                case 'created_at':
                    $row[] = $order->created_at->format('Y-m-d H:i:s');
                    break;
                case 'updated_at':
                    $row[] = $order->updated_at->format('Y-m-d H:i:s');
                    break;
                default:
                    $row[] = '';
            }
        }
        return $row;
    }
}