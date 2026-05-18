<?php

namespace Database\Seeders;

use App\Models\Category;
use Database\Factories\BookFactory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Activity 6 workflow: seed exactly 1,000 books (default) for export → re-import demos.
 *
 *   php artisan db:seed --class=BooksRefreshSeeder
 *
 * Optional: ACTIVITY_BOOK_COUNT=1000 (default) ACTIVITY_BOOK_CHUNK=500
 */
class BooksRefreshSeeder extends Seeder
{
  public function run(): void
  {
    $total = max(1, (int) env('ACTIVITY_BOOK_COUNT', 1000));
    $chunkSize = max(100, (int) env('ACTIVITY_BOOK_CHUNK', 500));

    $categoryIds = Category::query()->pluck('id')->all();

    if ($categoryIds === []) {
      $categoryIds = Category::factory(8)->create()->pluck('id')->all();
    }

    BookFactory::resetIsbnSequence();

    DB::transaction(function () {
      DB::table('reviews')->delete();
      DB::table('books')->delete();
    });

    $factory = new BookFactory;
    $inserted = 0;
    $start = microtime(true);

    while ($inserted < $total) {
      $limit = min($chunkSize, $total - $inserted);
      $batch = [];

      for ($i = 0; $i < $limit; $i++) {
        $row = $factory->definition();
        $row['category_id'] = $categoryIds[array_rand($categoryIds)];
        $batch[] = $row;
      }

      DB::table('books')->insert($batch);
      $inserted += $limit;

      unset($batch);
      gc_collect_cycles();
    }

    $elapsed = round(microtime(true) - $start, 2);
    $this->command?->info("BooksRefreshSeeder: inserted {$inserted} books in {$elapsed}s.");
    $this->command?->info('Next: export from Admin → Books export, then import the file (or re-run this seeder to reset catalog).');
  }
}
