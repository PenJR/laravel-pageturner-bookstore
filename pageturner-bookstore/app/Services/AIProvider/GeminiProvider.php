<?php

namespace App\Services\AIProvider;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use GuzzleHttp\Exception\ConnectException;
use RuntimeException;

class GeminiProvider implements AIProviderInterface
{
    protected Client $client;
    protected array $config;

    public function __construct(array $config)
    {
        $this->config = $config;

        $baseUri = rtrim(
            $config['base_uri'] ?? 'https://generativelanguage.googleapis.com',
            '/'
        ) . '/';

        $this->client = new Client([
            'base_uri' => $baseUri,
            'timeout' => (float) ($config['timeout'] ?? 60),
            'connect_timeout' => 10,
        ]);
    }

    public function generate(string $prompt, array $options = []): array
    {
        $apiKey = $this->config['key'] ?? null;

        if (!$apiKey) {
            throw new RuntimeException('GEMINI_API_KEY is not configured.');
        }

        $model = $options['model']
            ?? $this->config['model']
            ?? 'gemini-1.5-flash';

        $path = '/v1beta/models/' . urlencode($model) . ':generateContent';

        $attempts = 0;
        $maxAttempts = 2;

        while (true) {
            try {
                \Log::info('Gemini request start', [
                    'model' => $model
                ]);

                $response = $this->client->post($path, [
                    'query' => ['key' => $apiKey],

                    // 🔥 IMPORTANT: DO NOT let Guzzle silently throw
                    'http_errors' => false,

                    'json' => [
                        'contents' => [
                            [
                                'parts' => [
                                    ['text' => $prompt],
                                ],
                            ],
                        ],
                    ],
                    'headers' => [
                        'Content-Type' => 'application/json',
                    ],
                ]);

                $status = $response->getStatusCode();
                $body = json_decode((string) $response->getBody(), true);

                // 🔥 CRITICAL: handle API errors properly
                if ($status !== 200) {
                    throw new RuntimeException(
                        'Gemini API error (' . $status . '): ' . json_encode($body)
                    );
                }

                $text = $body['candidates'][0]['content']['parts'][0]['text'] ?? null;

                if (!is_string($text) || trim($text) === '') {
                    throw new RuntimeException('Gemini returned empty response.');
                }

                \Log::info('Gemini request success');

                return [
                    'text' => $text,
                    'meta' => [
                        'raw' => $body,
                        'model' => $model,
                        'provider' => 'gemini',
                    ],
                ];

            } catch (ConnectException|RequestException $e) {
                $attempts++;

                \Log::warning('Gemini network error', [
                    'attempt' => $attempts,
                    'error' => $e->getMessage(),
                ]);

                if ($attempts >= $maxAttempts) {
                    throw new RuntimeException(
                        'Gemini request failed after retries: ' . $e->getMessage(),
                        0,
                        $e
                    );
                }

                usleep(300000); // 300ms retry backoff
            }
        }
    }

    public function embed(string $input, array $options = []): array
    {
        $apiKey = $this->config['key'] ?? null;

        if (!$apiKey) {
            throw new RuntimeException('GEMINI_API_KEY is not configured.');
        }

        $model = $options['embedding_model']
            ?? $this->config['embedding_model']
            ?? 'text-embedding-004';

        $path = '/v1beta/models/' . urlencode($model) . ':embedContent';

        $response = $this->client->post($path, [
            'query' => ['key' => $apiKey],
            'http_errors' => false,
            'json' => [
                'content' => [
                    'parts' => [
                        ['text' => $input],
                    ],
                ],
            ],
            'headers' => [
                'Content-Type' => 'application/json',
            ],
        ]);

        $status = $response->getStatusCode();
        $body = json_decode((string) $response->getBody(), true);

        if ($status !== 200) {
            throw new RuntimeException('Gemini embed error: ' . json_encode($body));
        }

        return [
            'vector' => $body['embedding']['values'] ?? [],
            'meta' => [
                'raw' => $body,
                'model' => $model,
                'provider' => 'gemini',
            ],
        ];
    }
}