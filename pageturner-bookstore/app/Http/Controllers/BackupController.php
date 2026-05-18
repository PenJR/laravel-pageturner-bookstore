<?php

namespace App\Http\Controllers;

use App\Models\BackupLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BackupController extends Controller
{
    public function runBackup(Request $request)
    {
        $request->validate([
            'type' => 'required|in:full,files,database',
        ]);

        $type = $request->input('type');

        // Create log entry
        $log = BackupLog::create([
            'user_id' => Auth::id(),
            'type' => $type,
            'status' => 'started',
        ]);

        try {
            switch ($type) {
                case 'full':
                    Artisan::call('backup:run');
                    break;
                case 'files':
                    Artisan::call('backup:run', ['--only-files' => true]);
                    break;
                case 'database':
                    Artisan::call('backup:run', ['--only-db' => true]);
                    break;
            }

            $output = Artisan::output();

            $log->update([
                'status' => 'completed',
                'output' => $output,
            ]);

            DB::table('backup_monitoring')->insert([
                'backup_name' => config('backup.backup.name'),
                'checked_at' => now(),
                'healthy' => true,
                'newest_backup_age_hours' => 0,
                'total_size_bytes' => null,
                'details' => json_encode(['trigger' => 'manual', 'type' => $type]),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return response()->json([
                'message' => 'Backup completed successfully',
                'output' => $output,
            ]);
        } catch (\Exception $e) {
            $log->update([
                'status' => 'failed',
                'output' => $e->getMessage(),
            ]);

            return response()->json([
                'error' => 'Backup failed: ' . $e->getMessage(),
            ], 500);
        }
    }
}
