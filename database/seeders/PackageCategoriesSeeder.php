<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PackageCategoriesSeeder extends Seeder
{
    public function run()
    {
        DB::table('package_categories')->insert([
            [
                'id' => 9,
                'language_id' => 7,
                'name' => 'Holiday',
                'status' => 1,
                'serial_number' => 1,
                'created_at' => '2021-06-13 09:27:15',
                'updated_at' => '2021-06-13 11:00:56',
            ],
            [
                'id' => 10,
                'language_id' => 7,
                'name' => 'Mountains & Hills',
                'status' => 1,
                'serial_number' => 2,
                'created_at' => '2021-06-13 09:27:33',
                'updated_at' => '2021-06-13 11:00:48',
            ],
            [
                'id' => 11,
                'language_id' => 7,
                'name' => 'Vacation',
                'status' => 1,
                'serial_number' => 3,
                'created_at' => '2021-06-13 09:28:05',
                'updated_at' => '2021-06-13 09:28:05',
            ],
            [
                'id' => 12,
                'language_id' => 8,
                'name' => 'يوم الاجازة',
                'status' => 1,
                'serial_number' => 1,
                'created_at' => '2021-06-13 09:29:51',
                'updated_at' => '2021-06-13 11:03:51',
            ],
            [
                'id' => 13,
                'language_id' => 8,
                'name' => 'الجبل والتلال',
                'status' => 1,
                'serial_number' => 2,
                'created_at' => '2021-06-13 09:30:15',
                'updated_at' => '2021-06-13 11:04:03',
            ],
            [
                'id' => 14,
                'language_id' => 8,
                'name' => 'عطلة',
                'status' => 1,
                'serial_number' => 3,
                'created_at' => '2021-06-13 09:30:35',
                'updated_at' => '2021-06-13 09:30:35',
            ],
        ]);
    }
}