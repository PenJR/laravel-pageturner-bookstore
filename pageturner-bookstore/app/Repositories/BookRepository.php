<?php

namespace App\Repositories;

use App\Models\Book;
use Illuminate\Support\Facades\Cache;
use Illuminate\Database\Eloquent\Builder;

class BookRepository
{
    protected $model;

    public function __construct(Book $book)
    {
        $this->model = $book;
    }

    // Optimized catalog listing: select only needed columns, stable sort, cursor paginate
    public function listCatalog(array $filters = [], int $perPage = 100)
    {
        $query = $this->model->newQuery()->select(['id','title','slug','author','price','stock_quantity','published_at','is_active','category_id'])
            ->where('is_active', true);

        if (!empty($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }

        if (!empty($filters['price_min'])) {
            $query->where('price', '>=', $filters['price_min']);
        }

        // stable ordering to ensure cursor pagination consistency
        $query->orderBy('published_at', 'desc')->orderBy('id', 'desc');

        // use cursor pagination to keep memory low on large datasets
        return $query->cursorPaginate($perPage);
    }

    public function findByIsbn(string $isbn)
    {
        // cache ISBN lookups with a short TTL and tag for invalidation
        return Cache::tags(['isbn'])->remember('book:isbn:'.$isbn, 3600, function () use ($isbn) {
            return $this->model->where('isbn', $isbn)->select(['id','title','author','price','stock_quantity','is_active'])->first();
        });
    }

    public function searchFullText(string $q, int $perPage = 50)
    {
        // If using database fulltext
        return $this->model->whereRaw('MATCH(title, description) AGAINST(? IN BOOLEAN MODE)', [$q])
            ->select(['id','title','slug','author','price'])
            ->orderByRaw('MATCH(title, description) AGAINST(? IN BOOLEAN MODE) DESC', [$q])
            ->paginate($perPage);
    }
}
