<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Repositories\BookRepository;
use App\Services\BookCacheService;

class WarmCategoryCache implements ShouldQueue
{
    use InteractsWithQueue, Queueable, SerializesModels;

    protected $categoryId;

    public function __construct(int $categoryId)
    {
        $this->categoryId = $categoryId;
        $this->onConnection('redis');
        $this->onQueue('default');
    }

    public function handle(BookRepository $repo, BookCacheService $cache)
    {
        // Warm top 50 books for category into cache asynchronously
        $result = $repo->listCatalog(['category_id' => $this->categoryId], 50);
        $cache->cacheCategoryTop($this->categoryId, 'category:top:'.$this->categoryId, $result, 3600);
    }
}
