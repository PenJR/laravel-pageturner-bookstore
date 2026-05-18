<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class BookFactory extends Factory
{
  private static int $isbnSequence = 0;

  public function definition(): array
  {
    return [
      'category_id' => null,
      'title' => fake()->sentence(3),
      'author' => fake()->name(),
      'isbn' => $this->generateIsbn13(),
      'price' => fake()->randomFloat(2, 9.99, 99.99),
      'stock_quantity' => fake()->numberBetween(0, 500),
      'description' => fake()->paragraphs(2, true),
      'cover_image' => null,
      'created_at' => now(),
      'updated_at' => now(),
    ];
  }

  /**
   * Valid ISBN-13 with checksum (978 prefix + unique body for batch inserts).
   */
  protected function generateIsbn13(): string
  {
    self::$isbnSequence++;
    $body = str_pad((string) self::$isbnSequence, 9, '0', STR_PAD_LEFT);
    $raw = '978'.$body;

    $checksum = 0;
    for ($i = 0; $i < 12; $i++) {
      $digit = (int) $raw[$i];
      $checksum += ($i % 2 === 0) ? $digit : $digit * 3;
    }
    $checkDigit = (10 - ($checksum % 10)) % 10;

    return $raw.$checkDigit;
  }

  public static function resetIsbnSequence(): void
  {
    self::$isbnSequence = 0;
  }
}
