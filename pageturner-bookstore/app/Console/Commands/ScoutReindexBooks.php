<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Book;

class ScoutReindexBooks extends Command
{
    protected $signature = 'scout:books:reindex {--chunk=5000}';
    protected $description = 'Reindex books into the Scout driver in chunked, queued batches';

    public function handle()
    {
        $chunk = (int) $this->option('chunk');

        $this->info('Starting reindex. Chunk size: ' . $chunk);

        Book::query()->orderBy('id')->chunk($chunk, function ($books) {
            // Convert to collection and call searchable(); with Scout queue enabled,
            // this will dispatch indexing jobs instead of blocking.
            $this->info('Dispatching chunk for IDs ' . $books->first()->id . ' - ' . $books->last()->id);
            $books->searchable();
            // free memory
            unset($books);
            gc_collect_cycles();
        });

        $this->info('Reindex dispatch complete. Monitor queue workers for progress.');
        return 0;
    }
}
