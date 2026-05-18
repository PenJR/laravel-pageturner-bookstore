<?php

return [
    // Provider order for fallback. Default: Gemini Flash only (set AI_PROVIDERS=gemini,ollama for fallback).
    'providers' => array_values(array_filter(array_map('trim', explode(',', env('AI_PROVIDERS', 'gemini'))))),

    // Per-provider configuration. Keys to be provided in .env when available.
    'openai' => [
        'key' => env('OPENAI_API_KEY'),
        'model' => env('OPENAI_MODEL', 'gpt-4o-mini'),
        'base_uri' => env('OPENAI_BASE_URI', 'https://api.openai.com'),
        'timeout' => env('AI_PROVIDER_TIMEOUT', 10),
    ],

    'gemini' => [
    'key' => env('GEMINI_API_KEY'),
    'model' => env('GEMINI_MODEL', 'gemini-1.5-flash'),
    'embedding_model' => env('GEMINI_EMBEDDING_MODEL', 'text-embedding-004'),
    'base_uri' => env('GEMINI_BASE_URI', 'https://generativelanguage.googleapis.com'),
    'timeout' => env('AI_PROVIDER_TIMEOUT', 60),
],

    'huggingface' => [
        'key' => env('HF_API_KEY'),
        'timeout' => env('AI_PROVIDER_TIMEOUT', 10),
    ],

    'ollama' => [
        'base_uri' => env('OLLAMA_BASE_URI', 'http://127.0.0.1:11434'),
        'model' => env('OLLAMA_MODEL', 'llama2'),
        'timeout' => env('AI_PROVIDER_TIMEOUT', 10),
    ],

    // Cost tracking defaults
    'cost_defaults' => [
        'per_token' => 0.0,
        'per_request' => 0.0,
    ],
];
