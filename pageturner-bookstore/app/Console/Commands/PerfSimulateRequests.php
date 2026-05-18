<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use GuzzleHttp\Client;
use GuzzleHttp\Pool;
use GuzzleHttp\Promise;

class PerfSimulateRequests extends Command
{
    protected $signature = 'perf:simulate {--urls=} {--concurrency=50} {--iterations=1} {--timeout=10}';
    protected $description = 'Simulate concurrent HTTP requests against given URLs and report timings';

    public function handle()
    {
        $urls = array_filter(array_map('trim', explode(',', $this->option('urls') ?? '')));
        if (empty($urls)) {
            $this->error('Provide --urls=url1,url2');
            return 1;
        }

        $concurrency = (int) $this->option('concurrency');
        $iterations = (int) $this->option('iterations');
        $timeout = (int) $this->option('timeout');

        $client = new Client(['timeout' => $timeout]);

        $report = [];

        foreach ($urls as $url) {
            $this->info("Testing URL: {$url} with concurrency={$concurrency} iterations={$iterations}");
            $times = [];
            for ($it = 0; $it < $iterations; $it++) {
                $start = microtime(true);

                $requests = function ($total) use ($client, $url) {
                    for ($i = 0; $i < $total; $i++) {
                        yield function() use ($client, $url) {
                            return $client->getAsync($url);
                        };
                    }
                };

                $pool = new Pool($client, $requests($concurrency), [
                    'concurrency' => $concurrency,
                    'fulfilled' => function ($response, $index) use (&$times) {
                        // collect per-request timing handled externally
                    },
                    'rejected' => function ($reason, $index) {
                        // handle rejection
                    },
                ]);

                // Initiate the transfers and create a promise
                $promise = $pool->promise();
                $promise->wait();

                $elapsed = microtime(true) - $start;
                $times[] = $elapsed;
                $this->info("Iteration " . ($it+1) . " elapsed: " . round($elapsed, 4) . 's');
            }

            $avg = array_sum($times) / count($times);
            $report[$url] = ['avg' => $avg, 'min' => min($times), 'max' => max($times)];
        }

        // Print report
        $this->line('Performance report:');
        foreach ($report as $url => $r) {
            $this->line("{$url} -> avg: " . round($r['avg'], 4) . "s min: " . round($r['min'], 4) . "s max: " . round($r['max'], 4) . "s");
        }

        return 0;
    }
}
