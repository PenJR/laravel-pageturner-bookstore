<?php

return [
    'driver' => env('SCOUT_DRIVER', 'meilisearch'),
    'prefix' => env('SCOUT_PREFIX', ''),
    'queue' => true,
    'soft_delete' => false,
    'chunk' => [
        'searchable' => env('SCOUT_CHUNK_SEARCHABLE', 5000),
        'unsearchable' => env('SCOUT_CHUNK_UNSEARCHABLE', 5000),
    ],

    'meilisearch' => [
        'host' => env('MEILISEARCH_HOST', 'http://127.0.0.1:7700'),
        'key' => env('MEILISEARCH_KEY', null),
        'options' => [
            // default searchable and ranking rules can be preconfigured here
            'searchableAttributes' => ['title', 'description', 'author'],
            'displayedAttributes' => ['title', 'author', 'price', 'category_id'],
        ],
    ],
];
