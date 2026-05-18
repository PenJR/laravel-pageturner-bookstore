<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;

class BookCacheService
{
    protected $tags = ['books'];

    public function getBookByIsbn(string $isbn, $callback)
    {
        // cache ISBN lookups separately and tag for invalidation
        return Cache::tags(array_merge($this->tags, ['isbn']))->remember('book:isbn:'.$isbn, 3600, $callback);
    }

    public function cacheCategoryTop($categoryId, $key, $value, $ttl = 3600)
    {
        return Cache::tags(array_merge($this->tags, ['category:'.$categoryId]))->put($key, $value, $ttl);
    }

    public function getCategoryTop($categoryId, $key, $callback, $ttl = 3600)
    {
        return Cache::tags(array_merge($this->tags, ['category:'.$categoryId]))->remember($key, $ttl, $callback);
    }

    public function invalidateBook($book)
    {
        // invalidate by ISBN and category tags
        $tags = array_merge($this->tags, ['isbn', 'category:'.$book->category_id]);
        Cache::tags($tags)->flush();
    }
}
