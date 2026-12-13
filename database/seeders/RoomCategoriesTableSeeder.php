<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoomCategoriesTableSeeder extends Seeder
{
    public function run()
    {
        DB::table('room_categories')->insert([
            [
                'id' => 9,
                'language_id' => 7,
                'name' => 'Regular Room',
                'status' => 1,
                'serial_number' => 1,
                'created_at' => '2021-06-13 22:07:03',
                'updated_at' => '2021-06-13 22:07:03'
            ],
            [
                'id' => 10,
                'language_id' => 7,
                'name' => 'Deluxe Room',
                'status' => 1,
                'serial_number' => 2,
                'created_at' => '2021-06-13 22:07:13',
                'updated_at' => '2021-06-13 22:07:13'
            ],
            [
                'id' => 11,
                'language_id' => 7,
                'name' => 'Suite',
                'status' => 1,
                'serial_number' => 3,
                'created_at' => '2021-06-13 22:07:26',
                'updated_at' => '2021-06-13 22:07:26'
            ],
            [
                'id' => 12,
                'language_id' => 8,
                'name' => 'غرفة عادية',
                'status' => 1,
                'serial_number' => 1,
                'created_at' => '2021-06-13 22:11:11',
                'updated_at' => '2021-06-13 22:11:11'
            ],
            [
                'id' => 13,
                'language_id' => 8,
                'name' => 'غرفة ديلوكس',
                'status' => 1,
                'serial_number' => 2,
                'created_at' => '2021-06-13 22:11:26',
                'updated_at' => '2021-06-13 22:11:26'
            ],
            [
                'id' => 14,
                'language_id' => 8,
                'name' => 'جناح',
                'status' => 1,
                'serial_number' => 3,
                'created_at' => '2021-06-13 22:11:42',
                'updated_at' => '2021-06-13 22:11:42'
            ]
        ]);
    }
}