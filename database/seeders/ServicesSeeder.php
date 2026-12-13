<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ServicesSeeder extends Seeder
{
    public function run()
    {
        DB::table('services')->insert([
            [
                'id' => 7,
                'service_icon' => 'far fa-building',
                'details_page_status' => 1,
                'serial_number' => 1,
                'is_featured' => 1,
                'created_at' => '2021-06-13 09:07:09',
                'updated_at' => '2021-06-13 09:16:23',
            ],
            [
                'id' => 8,
                'service_icon' => 'far fa-lemon iconpicker-component',
                'details_page_status' => 1,
                'serial_number' => 2,
                'is_featured' => 1,
                'created_at' => '2021-06-13 09:10:12',
                'updated_at' => '2021-06-13 09:17:21',
            ],
            [
                'id' => 9,
                'service_icon' => 'fas fa-hiking',
                'details_page_status' => 1,
                'serial_number' => 3,
                'is_featured' => 1,
                'created_at' => '2021-06-13 09:11:44',
                'updated_at' => '2021-06-13 09:16:18',
            ],
            [
                'id' => 10,
                'service_icon' => 'fas fa-headset',
                'details_page_status' => 0,
                'serial_number' => 4,
                'is_featured' => 1,
                'created_at' => '2021-06-13 09:13:31',
                'updated_at' => '2021-06-13 09:16:16',
            ],
            [
                'id' => 11,
                'service_icon' => 'far fa-calendar-alt',
                'details_page_status' => 0,
                'serial_number' => 5,
                'is_featured' => 1,
                'created_at' => '2021-06-13 09:14:32',
                'updated_at' => '2021-06-13 09:16:14',
            ],
            [
                'id' => 12,
                'service_icon' => 'fas fa-dumbbell iconpicker-component',
                'details_page_status' => 0,
                'serial_number' => 6,
                'is_featured' => 1,
                'created_at' => '2021-06-13 09:15:50',
                'updated_at' => '2021-06-13 09:16:56',
            ],
        ]);
    }
}