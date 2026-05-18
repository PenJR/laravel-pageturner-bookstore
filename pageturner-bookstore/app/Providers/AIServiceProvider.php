<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\AIServiceManager;
use App\Services\AIProvider\OpenAIProvider;
use App\Services\AIProvider\GeminiProvider;
use App\Services\AIProvider\HuggingFaceProvider;
use App\Services\AIProvider\OllamaProvider;

class AIServiceProvider extends ServiceProvider
{
    public function register()
    {
        // Bind provider factories
        $this->app->singleton(OpenAIProvider::class, function ($app) {
            return new OpenAIProvider(config('ai.openai'));
        });

        $this->app->singleton(GeminiProvider::class, function ($app) {
            return new GeminiProvider(config('ai.gemini'));
        });

        $this->app->singleton(HuggingFaceProvider::class, function ($app) {
            return new HuggingFaceProvider(config('ai.huggingface'));
        });

        $this->app->singleton(OllamaProvider::class, function ($app) {
            return new OllamaProvider(config('ai.ollama'));
        });

        // Register AIServiceManager with provider order from config
        $this->app->singleton(AIServiceManager::class, function ($app) {
            $providers = [];
            foreach (config('ai.providers') as $name) {
                $name = trim($name);
                switch ($name) {
                    case 'openai': $providers[] = $app->make(OpenAIProvider::class); break;
                    case 'gemini': $providers[] = $app->make(GeminiProvider::class); break;
                    case 'huggingface': $providers[] = $app->make(HuggingFaceProvider::class); break;
                    case 'ollama': $providers[] = $app->make(OllamaProvider::class); break;
                }
            }
            return new AIServiceManager($providers);
        });
    }

    public function boot()
    {
        // no-op
    }
}
