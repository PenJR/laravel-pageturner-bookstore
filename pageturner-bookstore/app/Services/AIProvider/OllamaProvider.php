<?php

namespace App\Services\AIProvider;

use GuzzleHttp\Client;

class OllamaProvider implements AIProviderInterface
{
    protected $client;
    protected $config;

    public function __construct(array $config)
    {
        $this->config = $config;
        $this->client = new Client(['base_uri' => $config['base_uri'], 'timeout' => $config['timeout']]);
    }

    public function generate(string $prompt, array $options = []): array
    {
        // Ollama local API pattern
        $model = $this->config['model'] ?? 'llama2';
        $resp = $this->client->post("/api/models/{$model}/generate", [
            'json' => ['prompt' => $prompt, 'max_length' => $options['max_length'] ?? 512],
        ]);

        $body = json_decode((string) $resp->getBody(), true);
        $text = $body['result'] ?? ($body['text'] ?? '');
        return ['text' => $text, 'meta' => ['raw' => $body, 'estimated_cost' => 0]];
    }

    public function embed(string $input, array $options = []): array
    {
        // Ollama may not support embeddings; fallback to empty
        return ['vector' => [], 'meta' => ['raw' => null]];
    }
}
