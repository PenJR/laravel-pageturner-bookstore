<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Services\AIServiceManager;
use App\Services\AIProvider\AIProviderInterface;
use App\Models\AiUsageLog;

class AIProviderFallbackTest extends TestCase
{
    public function test_fallback_uses_next_provider_on_failure()
    {
        $first = new class implements AIProviderInterface {
            public function generate(string $prompt, array $options = []): array { throw new \Exception('fail'); }
            public function embed(string $input, array $options = []): array { return ['vector'=>[]]; }
        };

        $second = new class implements AIProviderInterface {
            public function generate(string $prompt, array $options = []): array { return ['text' => 'ok', 'meta'=>[]]; }
            public function embed(string $input, array $options = []): array { return ['vector'=>[]]; }
        };

        $manager = new AIServiceManager([$first, $second]);
        $res = $manager->generate('hello');
        $this->assertSame('ok', $res['text']);
    }
}
