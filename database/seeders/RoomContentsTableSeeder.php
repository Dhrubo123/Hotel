<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoomContentsTableSeeder extends Seeder
{
    public function run()
    {
        DB::table('room_contents')->insert([

            [
                'id' => 64,
                'language_id' => 7,
                'room_category_id' => 9,
                'room_id' => 31,
                'title' => 'Four Points by Sheraton Manhattan Midtown West',
                'slug' => 'four-points-by-sheraton-manhattan-midtown-west',
                'summary' => 'Lorem Ipsum is simply dummy text of the printing and typesetting industry.',
                'description' => '<p><strong>Lorem Ipsum</strong> is simply dummy text of the printing and typesetting industry...</p>',
                'amenities' => json_encode(["11","13","14","16"]),
                'meta_keywords' => null,
                'meta_description' => null,
                'created_at' => '2021-06-13 23:28:55',
                'updated_at' => '2021-06-13 23:28:55'
            ],

            [
                'id' => 65,
                'language_id' => 8,
                'room_category_id' => 12,
                'room_id' => 31,
                'title' => 'فور بوينتس باي شيراتون مانهاتن ميدتاون ويست',
                'slug' => 'فور-بوينتس-باي-شيراتون-مانهاتن-ميدتاون-ويست',
                'summary' => 'نالك العديد من الأنواع المتوفرة لنصوص لوريم إيبسوم...',
                'description' => '<p>نص عربي طويل خاص بوصف الغرفة...</p>',
                'amenities' => json_encode(["18","20","21","22"]),
                'meta_keywords' => null,
                'meta_description' => null,
                'created_at' => '2021-06-13 23:28:55',
                'updated_at' => '2021-06-13 23:28:55'
            ],

            [
                'id' => 66,
                'language_id' => 7,
                'room_category_id' => 9,
                'room_id' => 32,
                'title' => 'Hyatt Place New York City/Times Square',
                'slug' => 'hyatt-place-new-york-citytimes-square',
                'summary' => 'It is a long established fact that a reader will be distracted...',
                'description' => '<p>Room description content here...</p>',
                'amenities' => json_encode(["10","11","12","13"]),
                'meta_keywords' => null,
                'meta_description' => null,
                'created_at' => '2021-06-13 23:38:52',
                'updated_at' => '2021-06-13 23:38:52'
            ],

        ]);
    }
}