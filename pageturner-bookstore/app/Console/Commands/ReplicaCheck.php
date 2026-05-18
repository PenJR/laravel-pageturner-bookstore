<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;

class ReplicaCheck extends Command
{
    protected $signature = 'db:replica:check';
    protected $description = 'Verify read/write replica configuration exists and report read hosts';

    public function handle()
    {
        $conn = Config::get('database.connections.mysql', []);
        if (empty($conn['read']) || empty($conn['write'])) {
            $this->error('Read/write configuration missing for mysql connection.');
            return 2;
        }

        $read = $conn['read']['host'] ?? $conn['read'];
        $write = $conn['write']['host'] ?? $conn['write'];

        $this->info('Read hosts: ' . json_encode($read));
        $this->info('Write hosts: ' . json_encode($write));

        // Attempt a simple read query to ensure DB is reachable
        try {
            $row = DB::select('SELECT 1 as ok');
            $this->info('Read query executed successfully.');
        } catch (\Throwable $e) {
            $this->error('Read query failed: ' . $e->getMessage());
            return 3;
        }

        return 0;
    }
}
