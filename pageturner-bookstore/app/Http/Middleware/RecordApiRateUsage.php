<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class RecordApiRateUsage
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (! $request->is('api/*') || $response->getStatusCode() >= 500) {
            return $response;
        }

        $subjectKey = $request->user()
            ? 'user:'.$request->user()->getAuthIdentifier()
            : 'ip:'.$request->ip();

        $tier = (string) $request->attributes->get('api_tier', 'public');
        $windowStart = now()->startOfMinute()->toDateTimeString();

        $existing = DB::table('api_rate_limits')
            ->where('subject_key', $subjectKey)
            ->where('tier', $tier)
            ->where('window_start', $windowStart)
            ->first();

        if ($existing) {
            DB::table('api_rate_limits')->where('id', $existing->id)->update([
                'hits' => $existing->hits + 1,
                'updated_at' => now(),
            ]);
        } else {
            DB::table('api_rate_limits')->insert([
                'subject_key' => $subjectKey,
                'tier' => $tier,
                'window_start' => $windowStart,
                'hits' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return $response;
    }
}
