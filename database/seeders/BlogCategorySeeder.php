<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BlogCategorySeeder extends Seeder
{
    public function run()
    {
        DB::table('blog_categories')->insert([
            [
                'id' => 9,
                'language_id' => 7,
                'name' => 'Luxury',
                'status' => 1,
                'serial_number' => 1,
                'created_at' => '2021-06-14 00:16:33',
                'updated_at' => '2021-06-14 00:16:33',
            ],
            [
                'id' => 10,
                'language_id' => 7,
                'name' => 'Tour Places',
                'status' => 1,
                'serial_number' => 2,
                'created_at' => '2021-06-14 00:16:47',
                'updated_at' => '2021-06-14 00:16:47',
            ],
            [
                'id' => 11,
                'language_id' => 7,
                'name' => 'Vacations',
                'status' => 1,
                'serial_number' => 3,
                'created_at' => '2021-06-14 00:16:56',
                'updated_at' => '2021-06-14 00:16:56',
            ],
            [
                'id' => 12,
                'language_id' => 8,
                'name' => 'فخم. ترف',
                'status' => 1,
                'serial_number' => 1,
                'created_at' => '2021-06-14 00:17:19',
                'updated_at' => '2021-06-14 00:17:19',
            ],
            [
                'id' => 13,
                'language_id' => 8,
                'name' => 'الأماكن السياحية',
                'status' => 1,
                'serial_number' => 2,
                'created_at' => '2021-06-14 00:17:30',
                'updated_at' => '2021-06-14 00:17:30',
            ],
            [
                'id' => 14,
                'language_id' => 8,
                'name' => 'الاجازات',
                'status' => 1,
                'serial_number' => 3,
                'created_at' => '2021-06-14 00:17:42',
                'updated_at' => '2021-06-14 00:17:42',
            ],
        ]);
    }
}