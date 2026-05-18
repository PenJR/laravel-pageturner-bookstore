<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiBooksTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_books_index_returns_json_structure(): void
    {
        $category = Category::factory()->create();
        Book::factory()->count(2)->create(['category_id' => $category->id]);

        $response = $this->getJson('/api/books?per_page=1');

        $response->assertOk()
            ->assertJsonStructure([
                'data',
                'meta' => [
                    'path',
                    'perPage',
                    'nextCursor',
                    'prevCursor',
                    'hasMore',
                ],
            ]);
    }
}
