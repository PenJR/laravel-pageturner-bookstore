<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Database\Factories\BookFactory;

class MassBookSeeder extends Seeder
{
    // Chunk size per requirements (overridable via env for local verification)
    protected $chunkSize;
    protected $total;

    public function run()
    {
        // Preload static caches for FK validity
        $categoryIds = DB::table('categories')->pluck('id')->all();
        $publisherIds = DB::table('publishers')->pluck('id')->all();

        if (empty($categoryIds) || empty($publisherIds)) {
            $this->command->error('Require categories and publishers seeded first.');
            return;
        }

        $factory = new BookFactory();

        // allow overriding total/chunk via env for safe local runs
        $this->total = (int) env('MASS_SEED_TOTAL', 1000000);
        $this->chunkSize = (int) env('MASS_SEED_CHUNK', 5000);

        $inserted = 0;
        $start = microtime(true);

        while ($inserted < $this->total) {
            $batch = [];
            $limit = min($this->chunkSize, $this->total - $inserted);
            for ($i = 0; $i < $limit; $i++) {
                $data = $factory->definition();
                // assign valid foreign keys from static caches
                $data['category_id'] = $categoryIds[array_rand($categoryIds)];
                $data['publisher_id'] = $publisherIds[array_rand($publisherIds)];
                $batch[] = $data;
            }

            // Batch insert to keep memory low and fast
            DB::table('books')->insert($batch);

            $inserted += $limit;

            // Periodic garbage collection and memory relief
            unset($batch);
            gc_collect_cycles();

            // progress log
            if ($inserted % ($this->chunkSize * 2) === 0) {
                $this->command->info("Inserted {$inserted}/{$this->total} books. Elapsed: " . round(microtime(true) - $start, 2) . "s");
            }
        }

        $this->command->info('Mass seeding completed: ' . $inserted . ' records in ' . round(microtime(true) - $start, 2) . 's');
    }
}
