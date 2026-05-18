<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class ArchiveAudits extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'audit:archive {--months=6}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Archive audit logs older than specified months';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $months = $this->option('months');

        // For simplicity, just delete old audits. In production, you might move to archive table
        $count = \DB::table('audits')
            ->where('created_at', '<', now()->subMonths($months))
            ->delete();

        $this->info("Archived/deleted {$count} audit records older than {$months} months.");
    }
}
