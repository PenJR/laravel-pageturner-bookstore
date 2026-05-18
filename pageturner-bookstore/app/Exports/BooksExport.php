<?php

namespace App\Exports;

use App\Models\Book;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class BooksExport implements FromQuery, WithChunkReading, WithHeadings, WithMapping
{
    protected $filters;
    protected $columns;
    protected $exportLogId;

    public function __construct($filters = [], $columns = [], $exportLogId = null)
    {
        $this->filters = $filters;

        // Export columns now MATCH import expectations
        $this->columns = $columns ?: [
            'title',
            'author',
            'isbn',
            'price',
            'stock_quantity',
            'category',
            'description',
        ];

        $this->exportLogId = $exportLogId;
    }

    public function chunkSize(): int
    {
        return 1000;
    }

    public function query()
    {
        $query = Book::with('category');

        // Apply filters
        if (!empty($this->filters['category'])) {
            $query->where('category_id', $this->filters['category']);
        }

        if (!empty($this->filters['price_min'])) {
            $query->where('price', '>=', $this->filters['price_min']);
        }

        if (!empty($this->filters['price_max'])) {
            $query->where('price', '<=', $this->filters['price_max']);
        }

        if (!empty($this->filters['stock_status'])) {
            if ($this->filters['stock_status'] === 'in_stock') {
                $query->where('stock_quantity', '>', 0);
            } elseif ($this->filters['stock_status'] === 'out_of_stock') {
                $query->where('stock_quantity', '=', 0);
            }
        }

        if (!empty($this->filters['date_from'])) {
            $query->where('created_at', '>=', $this->filters['date_from']);
        }

        if (!empty($this->filters['date_to'])) {
            $query->where('created_at', '<=', $this->filters['date_to']);
        }

        return $query;
    }

    public function headings(): array
    {
        return [
            'title',
            'author',
            'isbn',
            'price',
            'stock_quantity',
            'category',
            'description',
        ];
    }

    public function map($book): array
    {
        return [
            $book->title,
            $book->author,

            // Force ISBN as string to avoid Excel scientific notation
            (string) $book->isbn,

            $book->price,
            $book->stock_quantity,

            // Human-readable category name
            $book->category->name ?? '',

            $book->description,
        ];
    }
}