<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BlogSeeder extends Seeder
{
    public function run()
    {
        DB::table('blogs')->insert([
            [
                'id' => 11,
                'blog_img' => '1623651596.jpg',
                'serial_number' => 1,
                'created_at' => '2021-06-14 00:19:56',
                'updated_at' => '2021-06-14 00:19:56',
            ],
            [
                'id' => 12,
                'blog_img' => '1623651794.jpg',
                'serial_number' => 2,
                'created_at' => '2021-06-14 00:23:14',
                'updated_at' => '2021-06-14 00:23:14',
            ],
            [
                'id' => 13,
                'blog_img' => '1623651866.jpg',
                'serial_number' => 3,
                'created_at' => '2021-06-14 00:24:26',
                'updated_at' => '2021-06-14 00:24:26',
            ],
            [
                'id' => 14,
                'blog_img' => '1623651967.jpg',
                'serial_number' => 4,
                'created_at' => '2021-06-14 00:26:07',
                'updated_at' => '2021-06-14 00:26:07',
            ],
            [
                'id' => 15,
                'blog_img' => '1623652108.jpg',
                'serial_number' => 5,
                'created_at' => '2021-06-14 00:28:28',
                'updated_at' => '2021-06-14 00:28:28',
            ],
            [
                'id' => 16,
                'blog_img' => '1623652157.jpg',
                'serial_number' => 6,
                'created_at' => '2021-06-14 00:29:17',
                'updated_at' => '2021-06-14 00:29:17',
            ],
        ]);
    }
}