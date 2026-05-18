<?php

namespace App\Services\AIProvider;

use GuzzleHttp\Client;

class HuggingFaceProvider implements AIProviderInterface
{
    protected $client;
    protected $config;

    public function __construct(array $config)
    {
        $this->config = $config;
        $this->client = new Client(['base_uri' => 'https://api-inference.huggingface.co', 'timeout' => $config['timeout']]);
    }

    public function generate(string $prompt, array $options = []): array
    {
        $model = $options['model'] ?? 'gpt2';
        $resp = $this->client->post("/models/{$model}", [
            'headers' => ['Authorization' => 'Bearer ' . $this->config['key']],
            'json' => ['inputs' => $prompt, 'options' => ['use_cache' => false]],
        ]);

        $body = json_decode((string) $resp->getBody(), true);
        $text = is_array($body) && isset($body[0]['generated_text']) ? $body[0]['generated_text'] : ($body['generated_text'] ?? '');

        return ['text' => $text, 'meta' => ['raw' => $body, 'estimated_cost' => 0]];
    }

    public function embed(string $input, array $options = []): array
    {
        // HF embeddings endpoint
        $model = $options['model'] ?? 'sentence-transformers/all-MiniLM-L6-v2';
        $resp = $this->client->post("/embeddings/{$model}", [
            'headers' => ['Authorization' => 'Bearer ' . $this->config['key']],
            'json' => ['input' => $input],
        ]);

        $body = json_decode((string) $resp->getBody(), true);
        $vector = $body['data'][0]['embedding'] ?? ($body['embedding'] ?? []);
        return ['vector' => $vector, 'meta' => ['raw' => $body]];
    }
}
