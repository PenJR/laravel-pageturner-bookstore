<?php

namespace App\Observers;

use App\Models\Book;
use App\Services\BookCacheService;

class BookObserver
{
    protected $cache;

    public function __construct(BookCacheService $cache)
    {
        $this->cache = $cache;
    }

    public function saved(Book $book)
    {
        $this->cache->invalidateBook($book);
    }

    public function deleted(Book $book)
    {
        $this->cache->invalidateBook($book);
    }
}
