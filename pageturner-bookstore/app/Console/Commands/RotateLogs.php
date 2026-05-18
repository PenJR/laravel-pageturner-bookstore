<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class RotateLogs extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'log:rotate {--keep=4}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Rotate Laravel logs, keeping specified number of files';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $logPath = storage_path('logs');
        $files = glob($logPath . '/laravel-*.log');

        if (count($files) <= $this->option('keep')) {
            $this->info('No log rotation needed.');
            return;
        }

        // Sort by modification time, newest first
        usort($files, function($a, $b) {
            return filemtime($b) - filemtime($a);
        });

        // Remove old files
        $toDelete = array_slice($files, $this->option('keep'));
        foreach ($toDelete as $file) {
            unlink($file);
            $this->info("Deleted old log file: " . basename($file));
        }

        $this->info('Log rotation completed.');
    }
}
