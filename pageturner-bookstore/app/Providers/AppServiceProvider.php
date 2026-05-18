<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use App\Models\Book;
use App\Observers\BookObserver;
use App\Services\BookCacheService;
use App\Policies\AiConversationPolicy;
use App\Models\AiConversation;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Register AI service provider bindings
        $this->app->register(\App\Providers\AIServiceProvider::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (filter_var(env('PREVENT_LAZY_LOADING', false), FILTER_VALIDATE_BOOL)) {
            Model::preventLazyLoading();
        }

        RateLimiter::for('api-tiered', function (Request $request) {
            $tier = (string) $request->attributes->get('api_tier', 'public');
            $by = (string) ($request->user()?->getAuthIdentifier() ?? $request->ip());

            return match ($tier) {
                'admin' => [
                    Limit::perMinute(1000)->by($by),
                    Limit::perSecond(30)->by($by.':burst'),
                ],
                'premium' => [
                    Limit::perMinute(300)->by($by),
                    Limit::perSecond(10)->by($by.':burst'),
                ],
                'standard' => [
                    Limit::perMinute(60)->by($by),
                    Limit::perSecond(5)->by($by.':burst'),
                ],
                default => [
                    Limit::perMinute(30)->by($by),
                    Limit::perSecond(3)->by($by.':burst'),
                ],
            };
        });

        RateLimiter::for('api-auth', function (Request $request) {
            return Limit::perMinute(10)->by($request->ip());
        });

        // Register Book observer for cache invalidation
        Book::observe(app(BookObserver::class));

        \Gate::policy(AiConversation::class, AiConversationPolicy::class);
    }
}
