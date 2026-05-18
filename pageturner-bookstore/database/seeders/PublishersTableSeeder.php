<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PublishersTableSeeder extends Seeder
{
    public function run()
    {
        $now = now();
        $rows = [];

        // Create 200 realistic publisher entries
        for ($i = 1; $i <= 200; $i++) {
            $name = 'Publisher ' . $i;
            $rows[] = ['name' => $name, 'slug' => \Str::slug($name), 'created_at' => $now, 'updated_at' => $now];
        }

        // chunk insert to be safe
        $chunks = array_chunk($rows, 50);
        foreach ($chunks as $chunk) {
            DB::table('publishers')->insert($chunk);
        }
    }
}
