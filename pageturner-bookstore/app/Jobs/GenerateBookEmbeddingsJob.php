<?php

namespace App\Jobs;

use App\Models\Book;
use App\Models\AiEmbedding;
use App\Services\AIServiceManager;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class GenerateBookEmbeddingsJob implements ShouldQueue
{
    use InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 3;

    protected $bookId;

    public function __construct(int $bookId)
    {
        $this->bookId = $bookId;
    }

    public function handle(AIServiceManager $ai)
    {
        $book = Book::find($this->bookId);
        if (!$book) return;

        $text = $book->title . ' ' . ($book->description ?? '');
        $res = $ai->embed($text);
        $vector = $res['vector'] ?? [];

        AiEmbedding::updateOrCreate(
            ['embeddable_type' => Book::class, 'embeddable_id' => $book->id],
            ['vector' => $vector]
        );
    }
}
