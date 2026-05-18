<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ScheduledTaskRecorder
{
    public static function markStarted(string $taskKey): void
    {
        $now = now();

        if (DB::table('scheduled_tasks')->where('task_key', $taskKey)->exists()) {
            DB::table('scheduled_tasks')->where('task_key', $taskKey)->update([
                'last_started_at' => $now,
                'updated_at' => $now,
            ]);

            return;
        }

        DB::table('scheduled_tasks')->insert([
            'task_key' => $taskKey,
            'last_started_at' => $now,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }

    public static function markSuccess(string $taskKey, ?string $message = null): void
    {
        DB::table('scheduled_tasks')->where('task_key', $taskKey)->update([
            'last_finished_at' => now(),
            'last_status' => 'success',
            'last_message' => $message,
            'success_count' => DB::raw('success_count + 1'),
            'updated_at' => now(),
        ]);

        Log::info('Scheduled task finished', ['task' => $taskKey, 'status' => 'success']);
    }

    public static function markFailure(string $taskKey, \Throwable $e): void
    {
        DB::table('scheduled_tasks')->where('task_key', $taskKey)->update([
            'last_finished_at' => now(),
            'last_status' => 'failed',
            'last_message' => $e->getMessage(),
            'failure_count' => DB::raw('failure_count + 1'),
            'updated_at' => now(),
        ]);

        Log::error('Scheduled task failed', [
            'task' => $taskKey,
            'exception' => $e->getMessage(),
        ]);
    }
}
