<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Services\AIServiceManager;

class RecommendationFlowTest extends TestCase
{
    public function test_recommend_endpoint_returns_results()
    {
        // mock AIServiceManager to return a simple embedding
        $mock = $this->createMock(AIServiceManager::class);
        $mock->method('embed')->willReturn(['vector'=>array_fill(0,8,0.1)]);

        $this->app->instance(AIServiceManager::class, $mock);

        $response = $this->postJson('/api/ai/recommend', ['query'=>'uplifting fantasy']);
        $response->assertStatus(200);
        $this->assertArrayHasKey('results', $response->json());
    }
}
