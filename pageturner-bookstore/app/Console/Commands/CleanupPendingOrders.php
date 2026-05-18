<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class CleanupPendingOrders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'order:cleanup-pending {--hours=24}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Cancel pending orders older than specified hours';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $hours = $this->option('hours');

        $count = \App\Models\Order::where('status', 'pending')
            ->where('created_at', '<', now()->subHours($hours))
            ->update(['status' => 'cancelled']);

        $this->info("Cancelled {$count} pending orders older than {$hours} hours.");
    }
}
