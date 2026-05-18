<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class PruneNotifications extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'notification:prune {--days=30}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Prune notifications older than specified days';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $days = $this->option('days');

        $count = \DB::table('notifications')
            ->where('created_at', '<', now()->subDays($days))
            ->delete();

        $this->info("Pruned {$count} notifications older than {$days} days.");
    }
}
