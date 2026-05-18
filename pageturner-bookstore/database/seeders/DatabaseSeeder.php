<?php
namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@pageturner.com',
            'role' => 'admin',
        ]);

        // Create customer users
        $customers = User::factory(10)->create(['role' => 'customer']);

        // Create categories
        $categories = Category::factory(8)->create();

        // Create books for each category
        foreach ($categories as $category) {
            Book::factory(5)->create(['category_id' => $category->id]);
        }

        // Create reviews
        $books = Book::all();
        foreach ($customers as $customer) {
            // Each customer reviews 3-5 random books
            $randomBooks = $books->random(rand(3, 5));
            foreach ($randomBooks as $book) {
                Review::factory()->create([
                    'user_id' => $customer->id,
                    'book_id' => $book->id,
                ]);
            }
        }

        // Activity 6 — 1,000 books for export / import demo (clears existing books first):
        //   php artisan db:seed --class=BooksRefreshSeeder
        // Optional: ACTIVITY_BOOK_COUNT=1000 ACTIVITY_BOOK_CHUNK=500
    }
}