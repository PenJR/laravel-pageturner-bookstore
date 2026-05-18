<?php

namespace App\Jobs;

use App\Services\AI\RecommendationService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\DB;

class ProcessRecommendationJob implements ShouldQueue
{
    use Queueable;

    public function __construct(
        protected int|string|null $userId,
        protected string $query
    ) {}

    public function handle(RecommendationService $rec): void
    {
        $results = $rec->recommend($this->query, 10);

        DB::table('ai_recommendation_logs')->insert([
            'user_id' => $this->userId,
            'query' => $this->query,
            'results' => json_encode($results),
            'provider_used' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
