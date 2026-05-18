<?php

namespace App\Services\AIProvider;

use GuzzleHttp\Client;

class OpenAIProvider implements AIProviderInterface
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
        // Use free-tier compatible endpoints where possible; this is an example using hypothetical endpoint
        $resp = $this->client->post('/v1/chat/completions', [
            'headers' => ['Authorization' => 'Bearer ' . $this->config['key']],
            'json' => [
                'model' => $this->config['model'],
                'messages' => [['role' => 'user', 'content' => $prompt]],
            ],
        ]);

        $body = json_decode((string) $resp->getBody(), true);
        $text = $body['choices'][0]['message']['content'] ?? ($body['data'][0]['text'] ?? '');

        return ['text' => $text, 'meta' => ['raw' => $body, 'estimated_cost' => 0]];
    }

    public function embed(string $input, array $options = []): array
    {
        // placeholder: OpenAI embeddings example
        $resp = $this->client->post('/v1/embeddings', [
            'headers' => ['Authorization' => 'Bearer ' . $this->config['key']],
            'json' => ['model' => $options['model'] ?? 'text-embedding-3-small', 'input' => $input],
        ]);

        $body = json_decode((string) $resp->getBody(), true);
        $vector = $body['data'][0]['embedding'] ?? [];
        return ['vector' => $vector, 'meta' => ['raw' => $body]];
    }
}
