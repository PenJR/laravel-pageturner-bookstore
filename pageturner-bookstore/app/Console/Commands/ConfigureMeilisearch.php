<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use MeiliSearch\Client;

class ConfigureMeilisearch extends Command
{
    protected $signature = 'meili:configure {--index=books}';
    protected $description = 'Configure Meilisearch index settings for PageTurner';

    public function handle()
    {
        $host = env('MEILISEARCH_HOST', 'http://127.0.0.1:7700');
        $key = env('MEILISEARCH_KEY', null);
        $client = new Client($host, $key);

        $indexName = $this->option('index');
        $index = $client->index($indexName);

        $this->info('Applying Meilisearch settings to index: ' . $indexName);

        $settings = [
            'searchableAttributes' => ['title', 'description', 'author'],
            'displayedAttributes' => ['title', 'author', 'price', 'category_id'],
            'stopWords' => ['the','a','an','and','of','in','on'],
            'rankingRules' => [
                'typo', 'words', 'proximity', 'attribute', 'sort', 'exactness',
            ],
            // Example synonyms (can be expanded)
            'synonyms' => [
                'sci-fi' => ['science fiction','sf'],
            ],
        ];

        $index->updateSettings($settings);

        $this->info('Meilisearch index settings applied (async).');
        return 0;
    }
}
