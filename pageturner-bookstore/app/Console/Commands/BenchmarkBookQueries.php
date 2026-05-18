<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Repositories\BookRepository;
use Illuminate\Support\Facades\DB;

class BenchmarkBookQueries extends Command
{
    protected $signature = 'benchmark:books {--iterations=10}';
    protected $description = 'Benchmark common book queries and report timings';

    protected $targets = [
        'isbn_lookup' => 0.05,
        'catalog_listing' => 0.1,
        'category_filter' => 0.15,
        'fulltext_search' => 0.3,
    ];

    public function handle(BookRepository $repo)
    {
        $iterations = (int) $this->option('iterations');
        $results = [];

        // warmup
        $this->info('Warmup pass...');
        $this->runOnce($repo);

        for ($i = 0; $i < $iterations; $i++) {
            $this->info("Run " . ($i+1));
            $results[] = $this->runOnce($repo);
        }

        // aggregate
        $summary = [];
        foreach (array_keys($this->targets) as $key) {
            $vals = array_column($results, $key);
            $summary[$key] = [
                'avg' => array_sum($vals) / count($vals),
                'min' => min($vals),
                'max' => max($vals),
            ];
        }

        $this->table(['metric','avg','min','max','target(s)'], array_map(function($k,$v){
            return [$k, round($v['avg'], 4), round($v['min'], 4), round($v['max'], 4), $this->targets[$k].'s'];
        }, array_keys($summary), $summary));

        // determine exit code compatible with CI: non-zero if any avg exceeds target
        $failed = false;
        foreach ($summary as $k => $v) {
            if ($v['avg'] > $this->targets[$k]) {
                $this->error("Target exceeded for {$k}: avg {$v['avg']} > {$this->targets[$k]}");
                $failed = true;
            }
        }

        return $failed ? 2 : 0;
    }

    protected function runOnce(BookRepository $repo)
    {
        $out = [];

        // ISBN lookup
        $isbn = DB::table('books')->inRandomOrder()->value('isbn');
        $t = microtime(true);
        $repo->findByIsbn($isbn);
        $out['isbn_lookup'] = microtime(true) - $t;

        // Catalog listing
        $t = microtime(true);
        $repo->listCatalog([], 50);
        $out['catalog_listing'] = microtime(true) - $t;

        // Category filter
        $cat = DB::table('books')->inRandomOrder()->value('category_id');
        $t = microtime(true);
        $repo->listCatalog(['category_id' => $cat], 50);
        $out['category_filter'] = microtime(true) - $t;

        // Fulltext search (small term)
        $term = DB::table('books')->inRandomOrder()->value('title');
        $t = microtime(true);
        $repo->searchFullText($term, 20);
        $out['fulltext_search'] = microtime(true) - $t;

        return $out;
    }
}
