<?php

namespace App\Services\AI;

use App\Models\Book;
use App\Services\AIServiceManager;
use Illuminate\Support\Facades\Log;

class RecommendationService
{
    public function __construct(
        protected AIServiceManager $ai
    ) {}

    /**
     * @return array<int, array{book: Book, score: float|null}>
     */
    public function recommend(string $query, int $limit = 10): array
    {
        $limit = min(max($limit, 1), 20);

        $dbResults = $this->searchCatalog($query, $limit);
        if (count($dbResults) >= min(3, $limit)) {
            return $dbResults;
        }

        try {
            $aiResults = $this->recommendFromCatalogViaAi($query, $limit);
            if ($aiResults !== []) {
                return $aiResults;
            }
        } catch (\Throwable $e) {
            Log::warning('AI catalog recommendation failed: '.$e->getMessage());
        }

        if ($dbResults !== []) {
            return $dbResults;
        }

        return Book::query()
            ->with('category')
            ->inRandomOrder()
            ->limit($limit)
            ->get()
            ->map(fn (Book $b) => ['book' => $b, 'score' => 0.5])
            ->all();
    }

    /**
     * @return array<int, array{book: Book, score: float|null}>
     */
    protected function searchCatalog(string $query, int $limit): array
    {
        $maxPrice = null;
        if (preg_match('/under\s*\$?\s*(\d+(?:\.\d+)?)/i', $query, $m)) {
            $maxPrice = (float) $m[1];
        }

        $stopWords = ['want', 'need', 'looking', 'book', 'books', 'read', 'about', 'with', 'under', 'over', 'the', 'and', 'for', 'that', 'this', 'some'];
        $words = array_values(array_filter(
            preg_split('/\s+/', strtolower($query)),
            fn ($w) => strlen($w) > 2 && ! in_array($w, $stopWords, true) && ! is_numeric($w)
        ));

        $builder = Book::query()->with('category');

        if ($maxPrice !== null) {
            $builder->where('price', '<=', $maxPrice);
        }

        if ($words !== []) {
            $builder->where(function ($q) use ($words) {
                foreach ($words as $word) {
                    $like = '%'.$word.'%';
                    $q->orWhere('title', 'like', $like)
                        ->orWhere('author', 'like', $like)
                        ->orWhere('description', 'like', $like)
                        ->orWhereHas('category', fn ($cq) => $cq->where('name', 'like', $like));
                }
            });
        } elseif ($maxPrice === null) {
            return [];
        }

        return $builder
            ->orderByDesc('stock_quantity')
            ->limit($limit)
            ->get()
            ->map(fn (Book $b) => ['book' => $b, 'score' => 1.0])
            ->all();
    }

    /**
     * @return array<int, array{book: Book, score: float|null}>
     */
    protected function recommendFromCatalogViaAi(string $query, int $limit): array
    {
        $maxPrice = null;
        if (preg_match('/under\s*\$?\s*(\d+(?:\.\d+)?)/i', $query, $m)) {
            $maxPrice = (float) $m[1];
        }

        $catalogQuery = Book::query()->with('category')->orderByDesc('stock_quantity');
        if ($maxPrice !== null) {
            $catalogQuery->where('price', '<=', $maxPrice);
        }

        $catalog = $catalogQuery->limit(100)->get();
        if ($catalog->isEmpty()) {
            return [];
        }

        $lines = $catalog->map(function (Book $b) {
            $category = $b->category->name ?? 'General';

            return sprintf(
                'ID %d | %s | %s | $%s | %s',
                $b->id,
                $b->title,
                $b->author,
                number_format((float) $b->price, 2),
                $category
            );
        })->implode("\n");

        $prompt = <<<PROMPT
The user is browsing a bookstore and asked: "{$query}"

From the catalog below, choose up to {$limit} book IDs that best match their request.
Reply with ONLY a JSON array of integers (book IDs), for example: [3,12,45]
Do not include any other text.

Catalog:
{$lines}
PROMPT;

        $resp = $this->ai->generate($prompt);
        $ids = $this->parseIdList((string) ($resp['text'] ?? ''));

        if ($ids === []) {
            return [];
        }

        $books = Book::with('category')->whereIn('id', $ids)->get()->keyBy('id');
        $results = [];

        foreach ($ids as $id) {
            if ($books->has($id)) {
                $results[] = ['book' => $books[$id], 'score' => 0.95];
            }
        }

        return $results;
    }

    /**
     * @return list<int>
     */
    protected function parseIdList(string $text): array
    {
        $text = trim($text);
        $text = preg_replace('/^```(?:json)?\s*|\s*```$/i', '', $text) ?? $text;

        $decoded = json_decode($text, true);
        if (is_array($decoded)) {
            return array_values(array_filter(array_map('intval', $decoded)));
        }

        if (preg_match('/\[([^\]]+)\]/', $text, $m)) {
            $decoded = json_decode('['.$m[1].']', true);
            if (is_array($decoded)) {
                return array_values(array_filter(array_map('intval', $decoded)));
            }
        }

        if (preg_match_all('/\b(\d+)\b/', $text, $m)) {
            return array_values(array_unique(array_map('intval', $m[1])));
        }

        return [];
    }
}
