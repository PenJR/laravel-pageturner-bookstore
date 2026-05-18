<?php

namespace App\Imports;

use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\ShouldQueue;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class UsersImport implements ToCollection, WithChunkReading, ShouldQueue, WithHeadingRow
{
    public $importLogId;

    public function __construct($importLogId)
    {
        $this->importLogId = $importLogId;
    }

    public function collection(Collection $rows)
    {
        $successCount = 0;
        $failedCount = 0;
        $errors = [];

        foreach ($rows as $row) {
            try {
                // Validate required fields
                $data = [
                    'name' => $row['name'] ?? null,
                    'email' => $row['email'] ?? null,
                    'password' => $row['password'] ?? null,
                    'role' => $row['role'] ?? 'customer',
                ];

                // Check if required fields are present
                if (empty($data['name']) || empty($data['email'])) {
                    throw new \Exception('Missing required fields: name, email');
                }

                // Validate email
                if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
                    throw new \Exception('Invalid email format');
                }

                // Validate role
                if (!in_array($data['role'], ['customer', 'admin'])) {
                    throw new \Exception('Invalid role. Must be customer or admin');
                }

                // Hash password if provided, else generate random
                if (!empty($data['password'])) {
                    $data['password'] = Hash::make($data['password']);
                } else {
                    $data['password'] = Hash::make(uniqid());
                }

                // Create user
                User::create($data);

                $successCount++;

            } catch (\Exception $e) {
                $failedCount++;
                $errors[] = [
                    'row' => $row->toArray(),
                    'error' => $e->getMessage()
                ];
                Log::error('User import error: ' . $e->getMessage(), ['row' => $row->toArray()]);
            }
        }

        // Update the import log
        DB::table('import_logs')->where('id', $this->importLogId)->update([
            'success_rows' => DB::raw('success_rows + ' . $successCount),
            'failed_rows' => DB::raw('failed_rows + ' . $failedCount),
            'errors' => json_encode($errors),
            'status' => 'completed'
        ]);
    }

    public function chunkSize(): int
    {
        return 1000;
    }
}