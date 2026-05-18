<?php

namespace App\Services;

use App\Services\AIProvider\AIProviderInterface;
use App\Models\AiUsageLog;
use App\Models\AiAuditLog;
use Illuminate\Support\Facades\Log;

class AIServiceManager
{
    protected $providers = [];

    public function __construct(iterable $providers)
    {
        // providers injected in order of preference
        $this->providers = $providers;
    }

    /**
     * Try providers in order until one succeeds. Log usage and audit failures.
     */
    public function generate(string $prompt, array $options = []): array
    {
        $lastException = null;

        foreach ($this->providers as $provider) {
            try {
                $providerName = get_class($provider);
                $start = microtime(true);
                $result = $provider->generate($prompt, $options);
                $duration = microtime(true) - $start;

                // Log usage
                AiUsageLog::create([
                    'provider' => $providerName,
                    'operation' => 'generate',
                    'request' => ['prompt' => $prompt, 'options' => $options],
                    'response' => $result,
                    'cost' => $result['meta']['estimated_cost'] ?? 0,
                    'currency' => 'USD',
                ]);

                // Audit success
                AiAuditLog::create(['action' => 'provider_success', 'notes' => "Provider {$providerName} succeeded", 'context' => ['duration' => $duration]]);

                return $result;
            } catch (\Throwable $e) {
                $lastException = $e;
                $providerName = get_class($provider);
                Log::warning('AI provider failed', ['provider' => $providerName, 'error' => $e->getMessage()]);
                AiAuditLog::create(['action' => 'provider_failure', 'notes' => $e->getMessage(), 'context' => ['provider' => $providerName]]);
                // try next provider
                continue;
            }
        }

        // All providers failed
        throw $lastException ?: new \RuntimeException('No AI providers available');
    }

    /**
     * Produce embeddings using first available provider
     */
    public function embed(string $input, array $options = []): array
    {
        $lastException = null;
        foreach ($this->providers as $provider) {
            try {
                $providerName = get_class($provider);
                $start = microtime(true);
                $result = $provider->embed($input, $options);
                $duration = microtime(true) - $start;

                AiUsageLog::create([
                    'provider' => $providerName,
                    'operation' => 'embed',
                    'request' => ['input' => mb_substr($input,0,1000)],
                    'response' => $result,
                    'cost' => $result['meta']['estimated_cost'] ?? 0,
                ]);

                AiAuditLog::create(['action' => 'embed_success', 'notes' => "Provider {$providerName} succeeded", 'context' => ['duration' => $duration]]);

                return $result;
            } catch (\Throwable $e) {
                $lastException = $e;
                AiAuditLog::create(['action' => 'embed_failure', 'notes' => $e->getMessage(), 'context' => ['provider' => $providerName]]);
                continue;
            }
        }

        throw $lastException ?: new \RuntimeException('No embedding providers available');
    }
}
