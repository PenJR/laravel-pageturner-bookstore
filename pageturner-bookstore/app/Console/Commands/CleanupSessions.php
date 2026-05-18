<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class CleanupSessions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'session:cleanup';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clean up expired sessions from database';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        if (config('session.driver') === 'database') {
            $count = \DB::table('sessions')
                ->where('last_activity', '<', now()->subMinutes(config('session.lifetime'))->getTimestamp())
                ->delete();

            $this->info("Deleted {$count} expired sessions.");
        } else {
            $this->info('Session driver is not database. No cleanup needed.');
        }
    }
}
