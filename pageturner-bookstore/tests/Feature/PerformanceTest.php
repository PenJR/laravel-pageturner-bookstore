<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class PerformanceTest extends TestCase
{
    /**
     * Simulate 50 concurrent requests to critical endpoints and assert timings.
     * This test expects a running application or reachable base URL in TEST_BASE_URL env var.
     */
    public function test_concurrent_endpoints_meet_thresholds()
    {
        $base = env('TEST_BASE_URL', 'http://127.0.0.1:8000');

        $urls = [
            $base . '/api/books',
            $base . '/api/books?category=1',
        ];

        $opt = '--urls=' . implode(',', $urls) . ' --concurrency=50 --iterations=2 --timeout=20';

        $exit = Artisan::call('perf:simulate', [
            '--urls' => implode(',', $urls),
            '--concurrency' => 50,
            '--iterations' => 2,
            '--timeout' => 20,
        ]);

        $output = Artisan::output();

        // Basic assertions: command succeeded and printed a report
        $this->assertSame(0, $exit, 'perf:simulate failed: ' . $output);
        $this->assertStringContainsString('Performance report:', $output);
    }
}
