<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BrandSeeder extends Seeder
{
    public function run()
    {
        DB::table('brands')->insert([

            [
                'id' => 26,
                'language_id' => 7,
                'brand_img' => '1624260969.png',
                'brand_url' => 'http://example.com/',
                'serial_number' => 1,
                'created_at' => '2021-06-14 02:06:14',
                'updated_at' => '2021-06-21 01:36:09',
            ],
            [
                'id' => 27,
                'language_id' => 7,
                'brand_img' => '1624260980.png',
                'brand_url' => 'http://example.com/',
                'serial_number' => 2,
                'created_at' => '2021-06-14 02:06:28',
                'updated_at' => '2021-06-21 01:36:20',
            ],
            [
                'id' => 28,
                'language_id' => 7,
                'brand_img' => '1624260990.png',
                'brand_url' => 'http://example.com/',
                'serial_number' => 3,
                'created_at' => '2021-06-14 02:06:42',
                'updated_at' => '2021-06-21 01:36:30',
            ],
            [
                'id' => 29,
                'language_id' => 7,
                'brand_img' => '1624261000.png',
                'brand_url' => 'http://example.com/',
                'serial_number' => 4,
                'created_at' => '2021-06-14 02:06:54',
                'updated_at' => '2021-06-21 01:36:40',
            ],
            [
                'id' => 30,
                'language_id' => 7,
                'brand_img' => '1624261012.png',
                'brand_url' => 'http://example.com/',
                'serial_number' => 5,
                'created_at' => '2021-06-14 02:07:04',
                'updated_at' => '2021-06-21 01:36:52',
            ],
            [
                'id' => 31,
                'language_id' => 7,
                'brand_img' => '1624261023.png',
                'brand_url' => 'http://example.com/',
                'serial_number' => 6,
                'created_at' => '2021-06-14 02:07:21',
                'updated_at' => '2021-06-21 01:37:03',
            ],
            [
                'id' => 32,
                'language_id' => 7,
                'brand_img' => '1624261034.png',
                'brand_url' => 'http://example.com/',
                'serial_number' => 7,
                'created_at' => '2021-06-14 02:07:36',
                'updated_at' => '2021-06-21 01:37:14',
            ],
            [
                'id' => 33,
                'language_id' => 8,
                'brand_img' => '1624261371.png',
                'brand_url' => 'http://example.com/',
                'serial_number' => 1,
                'created_at' => '2021-06-14 02:06:14',
                'updated_at' => '2021-06-21 01:42:51',
            ],
            [
                'id' => 34,
                'language_id' => 8,
                'brand_img' => '1624261435.png',
                'brand_url' => 'http://example.com/',
                'serial_number' => 2,
                'created_at' => '2021-06-14 02:06:28',
                'updated_at' => '2021-06-21 01:43:55',
            ],
            [
                'id' => 35,
                'language_id' => 8,
                'brand_img' => '1624261450.png',
                'brand_url' => 'http://example.com/',
                'serial_number' => 3,
                'created_at' => '2021-06-14 02:06:42',
                'updated_at' => '2021-06-21 01:44:10',
            ],
            [
                'id' => 36,
                'language_id' => 8,
                'brand_img' => '1624261462.png',
                'brand_url' => 'http://example.com/',
                'serial_number' => 4,
                'created_at' => '2021-06-14 02:06:54',
                'updated_at' => '2021-06-21 01:44:22',
            ],
            [
                'id' => 37,
                'language_id' => 8,
                'brand_img' => '1624261474.png',
                'brand_url' => 'http://example.com/',
                'serial_number' => 5,
                'created_at' => '2021-06-14 02:07:04',
                'updated_at' => '2021-06-21 01:44:34',
            ],
            [
                'id' => 38,
                'language_id' => 8,
                'brand_img' => '1624261486.png',
                'brand_url' => 'http://example.com/',
                'serial_number' => 6,
                'created_at' => '2021-06-14 02:07:21',
                'updated_at' => '2021-06-21 01:44:46',
            ],
            [
                'id' => 39,
                'language_id' => 8,
                'brand_img' => '1624261499.png',
                'brand_url' => 'http://example.com/',
                'serial_number' => 7,
                'created_at' => '2021-06-14 02:07:36',
                'updated_at' => '2021-06-21 01:44:59',
            ],

        ]);
    }
}