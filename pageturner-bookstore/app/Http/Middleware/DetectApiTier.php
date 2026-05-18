<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DetectApiTier
{
    public function handle(Request $request, Closure $next): Response
    {
        $tier = 'public';

        if ($request->user()) {
            if ($request->user()->isAdmin()) {
                $tier = 'admin';
            } elseif (($request->user()->role ?? '') === 'premium') {
                $tier = 'premium';
            } else {
                $tier = 'standard';
            }
        }

        $request->attributes->set('api_tier', $tier);

        return $next($request);
    }
}
