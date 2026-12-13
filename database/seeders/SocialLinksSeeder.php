<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SocialLinksSeeder extends Seeder
{
    public function run()
    {
        DB::table('social_links')->insert([
            [
                'id' => 1,
                'icon' => 'fab fa-facebook-f',
                'url' => 'https://www.facebook.com',
                'serial_number' => 1,
                'created_at' => '2021-04-12 07:15:06',
                'updated_at' => '2021-04-12 07:15:06',
            ],
            [
                'id' => 2,
                'icon' => 'fab fa-google',
                'url' => 'https://www.google.com',
                'serial_number' => 2,
                'created_at' => '2021-04-12 07:16:01',
                'updated_at' => '2021-04-12 07:16:01',
            ],
            [
                'id' => 3,
                'icon' => 'fab fa-instagram',
                'url' => 'https://www.instagram.com',
                'serial_number' => 3,
                'created_at' => '2021-04-12 07:16:44',
                'updated_at' => '2021-04-12 07:16:44',
            ],
            [
                'id' => 4,
                'icon' => 'fab fa-twitter',
                'url' => 'https://www.twitter.com',
                'serial_number' => 4,
                'created_at' => '2021-04-12 07:17:19',
                'updated_at' => '2021-04-12 07:17:19',
            ],
        ]);
    }
}