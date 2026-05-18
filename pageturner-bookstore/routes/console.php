<?php

use App\Support\ScheduledTaskRecorder;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

$telemetry = function (string $taskKey, callable $register): void {
    $register()
        ->before(function () use ($taskKey) {
            ScheduledTaskRecorder::markStarted($taskKey);
        })
        ->onSuccess(function () use ($taskKey) {
            ScheduledTaskRecorder::markSuccess($taskKey);
        })
        ->onFailure(function () use ($taskKey) {
            ScheduledTaskRecorder::markFailure($taskKey, new \RuntimeException('Scheduled command exited with a non-zero status.'));
        });
};

$telemetry('backup:run', fn () => Schedule::command('backup:run')
    ->dailyAt('02:00')
    ->withoutOverlapping());

$telemetry('backup:run-weekly', fn () => Schedule::command('backup:run')
    ->weeklyOn(0, '02:30')
    ->withoutOverlapping());

$telemetry('backup:clean', fn () => Schedule::command('backup:clean')
    ->dailyAt('03:00')
    ->withoutOverlapping());

$telemetry('backup:monitor', fn () => Schedule::command('backup:monitor')
    ->weeklyOn(1, '08:00')
    ->withoutOverlapping());

$telemetry('order:cleanup-pending', fn () => Schedule::command('order:cleanup-pending')
    ->hourly()
    ->withoutOverlapping());

$telemetry('session:cleanup', fn () => Schedule::command('session:cleanup')
    ->daily()
    ->withoutOverlapping());

$telemetry('log:rotate', fn () => Schedule::command('log:rotate')
    ->weekly()
    ->withoutOverlapping());

$telemetry('report:generate-daily', fn () => Schedule::command('report:generate-daily')
    ->dailyAt('06:00')
    ->withoutOverlapping());

$telemetry('notification:prune', fn () => Schedule::command('notification:prune')
    ->weekly()
    ->withoutOverlapping());

$telemetry('audit:archive', fn () => Schedule::command('audit:archive')
    ->monthly()
    ->withoutOverlapping());
