<?php

namespace App\Services\AIProvider;

interface AIProviderInterface
{
    /**
     * Send a text generation request to the provider and return ['text' => string, 'meta' => array]
     */
    public function generate(string $prompt, array $options = []): array;

    /**
     * Optionally produce embeddings
     */
    public function embed(string $input, array $options = []): array;
}
