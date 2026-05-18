<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Config;

class Lab7Verify extends Command
{
    protected $signature = 'lab7:verify {--small=10000}';
    protected $description = 'Run a safe small-scale verification of Lab 7 flows: seed small dataset, refresh MVs, run benchmarks';

    public function handle()
    {
        $small = (int) $this->option('small');

        $this->info('Running Lab7 verification with small seed size: ' . $small);

        // migrate
        $this->callSilent('migrate:fresh');

        // seed categories & publishers
        $this->call('db:seed', ['--class' => 'Database\\Seeders\\CategoriesTableSeeder']);
        $this->call('db:seed', ['--class' => 'Database\\Seeders\\PublishersTableSeeder']);

        // run MassBookSeeder with small total via env
        putenv('MASS_SEED_TOTAL=' . $small);
        putenv('MASS_SEED_CHUNK=1000');
        $this->call('db:seed', ['--class' => 'Database\\Seeders\\MassBookSeeder']);

        // refresh materialized views
        $this->call('mv:refresh');

        // run a quick benchmark
        $this->call('benchmark:books', ['--iterations' => 2]);

        // run perf simulate against local endpoints (if serve running)
        $this->call('perf:simulate', ['--urls' => 'http://127.0.0.1:8000/api/books', '--concurrency' => 10, '--iterations' => 1]);

        // partition & replica checks
        $this->call('db:partition:check', ['--year' => 2010]);
        $this->call('db:replica:check');

        $this->info('Lab7 verification complete. Review output above for any failures.');
        return 0;
    }
}
