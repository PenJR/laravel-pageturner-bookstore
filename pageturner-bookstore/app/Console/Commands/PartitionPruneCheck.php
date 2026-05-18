<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class PartitionPruneCheck extends Command
{
    protected $signature = 'db:partition:check {--year=2010}';
    protected $description = 'Check whether partition pruning is being used for YEAR(published_at) queries';

    public function handle()
    {
        $year = (int) $this->option('year');
        $sql = "EXPLAIN PARTITIONS SELECT id FROM books WHERE YEAR(published_at) = ? LIMIT 1";
        $res = DB::select($sql, [$year]);

        if (empty($res)) {
            $this->error('No EXPLAIN output returned.');
            return 2;
        }

        $row = (array) $res[0];
        $partitions = $row['partitions'] ?? $row['Partitions'] ?? null;

        if ($partitions) {
            $this->info('Partition pruning likely in effect. Partitions: ' . $partitions);
            return 0;
        }

        $this->warn('No partition pruning detected in EXPLAIN output.');
        return 1;
    }
}
