<?php

namespace App\Imports;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Contracts\Queue\ShouldQueue;

use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

use Maatwebsite\Excel\Events\AfterImport;
use Maatwebsite\Excel\Events\ImportFailed;

class BooksImport implements ToCollection, WithChunkReading, ShouldQueue, WithHeadingRow, WithEvents
{
    public $importLogId;

    protected string $duplicateMode;

    protected array $chunkErrors = [];

    protected bool $headersValidated = false;

    public function __construct($importLogId, string $duplicateMode = 'update')
    {
        $this->importLogId = $importLogId;

        $this->duplicateMode = in_array($duplicateMode, ['update', 'skip'], true)
            ? $duplicateMode
            : 'update';
    }

    public function collection(Collection $rows)
    {
        if ($rows->isEmpty()) {
            return;
        }

        if (!$this->headersValidated) {
            $this->assertRequiredHeaders($this->normalizeRow($rows->first()));
            $this->headersValidated = true;
        }

        $successCount = 0;
        $failedCount = 0;
        $skippedCount = 0;

        $validPayloads = [];

        foreach ($rows as $index => $row) {

            $row = $this->normalizeRow($row);

            $rowNumber = $index + 2;

            try {

                // Backward compatibility:
                // if "category_id" contains category name
                if (
                    isset($row['category_id']) &&
                    !is_numeric($row['category_id'])
                ) {
                    $row['category'] = $row['category_id'];
                    unset($row['category_id']);
                }

                // Handle Excel scientific notation ISBNs
                $rawIsbn = (string) ($row['isbn'] ?? '');

                if (str_contains($rawIsbn, 'E+')) {
                    $rawIsbn = number_format((float) $rawIsbn, 0, '', '');
                }

                $isbn = strtoupper(
                    preg_replace('/[^0-9Xx]/', '', $rawIsbn) ?? ''
                );

                $categoryId = $this->resolveCategoryId($row);

                $stock = $row['stock'] ?? $row['stock_quantity'] ?? null;

                $data = [
                    'isbn' => $isbn,
                    'title' => isset($row['title'])
                        ? trim((string) $row['title'])
                        : null,

                    'author' => isset($row['author'])
                        ? trim((string) $row['author'])
                        : null,

                    'price' => $row['price'] ?? null,

                    'stock_quantity' => $stock,

                    'category_id' => $categoryId,

                    'description' => isset($row['description'])
                        ? trim((string) $row['description'])
                        : null,
                ];

                $validator = Validator::make($data, [
                    'isbn' => [
                        'required',
                        function ($attribute, $value, $fail) {
                            if (!$this->isValidIsbn((string) $value)) {
                                $fail('The ISBN must be valid.');
                            }
                        }
                    ],

                    'title' => ['required', 'string', 'max:255'],

                    'author' => ['required', 'string', 'max:255'],

                    'price' => ['required', 'numeric', 'gt:0', 'max:9999.99'],

                    'stock_quantity' => ['required', 'integer', 'min:0'],

                    'category_id' => ['required', 'exists:categories,id'],

                    // description now optional
                    'description' => ['nullable', 'string', 'max:10000'],
                ]);

                if ($validator->fails()) {
                    throw new \RuntimeException(
                        $validator->errors()->first()
                    );
                }

                $validPayloads[] = array_merge($data, [
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

            } catch (\Exception $e) {

                $failedCount++;

                $this->chunkErrors[] = [
                    'row_number' => $rowNumber,
                    'row' => $row->toArray(),
                    'error' => $e->getMessage(),
                ];

                Log::error('Book import error', [
                    'row' => $row->toArray(),
                    'error' => $e->getMessage(),
                ]);
            }
        }

        // Handle duplicate mode
        if ($validPayloads !== []) {

            if ($this->duplicateMode === 'skip') {

                $isbns = array_column($validPayloads, 'isbn');

                $existing = Book::whereIn('isbn', $isbns)
                    ->pluck('isbn')
                    ->all();

                $existingSet = array_flip($existing);

                $filtered = [];

                foreach ($validPayloads as $payload) {

                    if (isset($existingSet[$payload['isbn']])) {

                        $skippedCount++;

                        continue;
                    }

                    $filtered[] = $payload;
                }

                $validPayloads = $filtered;
            }

            if ($validPayloads !== []) {

                Book::upsert(
                    $validPayloads,
                    ['isbn'],
                    [
                        'category_id',
                        'title',
                        'author',
                        'price',
                        'stock_quantity',
                        'description',
                        'updated_at'
                    ]
                );

                $successCount += count($validPayloads);
            }
        }

        DB::table('import_logs')
            ->where('id', $this->importLogId)
            ->update([
                'success_rows' => DB::raw("success_rows + {$successCount}"),
                'failed_rows' => DB::raw("failed_rows + {$failedCount}"),
                'skipped_rows' => DB::raw("skipped_rows + {$skippedCount}"),
                'errors' => json_encode(
                    $this->mergeErrors($this->chunkErrors)
                ),
                'updated_at' => now(),
            ]);

        $this->chunkErrors = [];
    }

    public function chunkSize(): int
    {
        return 1000;
    }

    public function registerEvents(): array
    {
        return [

            AfterImport::class => function () {

                $log = DB::table('import_logs')
                    ->where('id', $this->importLogId)
                    ->first();

                if ($log) {

                    $total =
                        (int) $log->success_rows +
                        (int) $log->failed_rows +
                        (int) ($log->skipped_rows ?? 0);

                    DB::table('import_logs')
                        ->where('id', $this->importLogId)
                        ->update([
                            'status' => 'completed',
                            'total_rows' => $total,
                            'updated_at' => now(),
                        ]);
                }
            },

            ImportFailed::class => function (ImportFailed $event) {

                $existingErrors = $this->mergeErrors([]);

                $existingErrors[] = [
                    'error' => $event->getException()->getMessage(),
                ];

                DB::table('import_logs')
                    ->where('id', $this->importLogId)
                    ->update([
                        'status' => 'failed',
                        'errors' => json_encode($existingErrors),
                        'updated_at' => now(),
                    ]);
            },
        ];
    }

    private function normalizeRow(Collection $row): Collection
    {
        return collect(
            $row->mapWithKeys(fn ($value, $key) => [
                str_replace('-', '_', strtolower((string) $key)) => $value,
            ])
        );
    }

    private function assertRequiredHeaders(Collection $firstRow): void
    {
        $keys = $firstRow->keys()->all();

        $required = [
            'isbn',
            'title',
            'author',
            'price',
        ];

        foreach ($required as $col) {

            if (!in_array($col, $keys, true)) {
                throw new \RuntimeException(
                    "Missing required column: {$col}"
                );
            }
        }

        $hasStock =
            in_array('stock', $keys, true) ||
            in_array('stock_quantity', $keys, true);

        $hasCategory =
            in_array('category_id', $keys, true) ||
            in_array('category', $keys, true);

        if (!$hasStock) {
            throw new \RuntimeException(
                'Missing stock column'
            );
        }

        if (!$hasCategory) {
            throw new \RuntimeException(
                'Missing category column'
            );
        }
    }

    private function resolveCategoryId(Collection $row): ?int
    {
        if (
            isset($row['category_id']) &&
            $row['category_id'] !== '' &&
            $row['category_id'] !== null
        ) {
            return (int) $row['category_id'];
        }

        if (
            isset($row['category']) &&
            trim((string) $row['category']) !== ''
        ) {
            return Category::where(
                'name',
                trim((string) $row['category'])
            )->value('id');
        }

        return null;
    }

    private function mergeErrors(array $newErrors): array
    {
        $log = DB::table('import_logs')
            ->where('id', $this->importLogId)
            ->first();

        $existing = [];

        if ($log && !empty($log->errors)) {

            $decoded = json_decode($log->errors, true);

            $existing = is_array($decoded)
                ? $decoded
                : [];
        }

        return array_values(
            array_merge($existing, $newErrors)
        );
    }

    private function isValidIsbn(string $isbn): bool
    {
        $isbn = strtoupper(
            preg_replace('/[^0-9X]/', '', $isbn) ?? ''
        );

        // ISBN-10
        if (strlen($isbn) === 10) {

            $sum = 0;

            for ($i = 0; $i < 9; $i++) {

                if (!ctype_digit($isbn[$i])) {
                    return false;
                }

                $sum += (int) $isbn[$i] * (10 - $i);
            }

            $checksum =
                $isbn[9] === 'X'
                    ? 10
                    : (ctype_digit($isbn[9])
                        ? (int) $isbn[9]
                        : -1);

            if ($checksum < 0) {
                return false;
            }

            return (($sum + $checksum) % 11) === 0;
        }

        // ISBN-13
        if (strlen($isbn) === 13 && ctype_digit($isbn)) {

            $sum = 0;

            for ($i = 0; $i < 12; $i++) {

                $sum +=
                    (int) $isbn[$i] *
                    ($i % 2 === 0 ? 1 : 3);
            }

            $checkDigit = (10 - ($sum % 10)) % 10;

            return $checkDigit === (int) $isbn[12];
        }

        return false;
    }
}