<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategoriesTableSeeder extends Seeder
{
    public function run()
    {
        $now = now();
        $names = [
            'Fiction','Non-Fiction','Science','History','Biography','Children','Young Adult','Fantasy','Mystery','Romance',
            'Horror','Self-Help','Business','Technology','Travel','Health','Cooking','Art','Comics','Education',
            'Poetry','Religion','Philosophy','Science Fiction','Reference','Sports','Photography','Music','Politics','Law'
        ];

        $rows = [];
        foreach ($names as $name) {
            $rows[] = ['name' => $name, 'created_at' => $now, 'updated_at' => $now];
        }

        DB::table('categories')->insert($rows);
    }
}
