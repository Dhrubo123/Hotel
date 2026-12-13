<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PagesTableSeeder extends Seeder
{
    public function run()
    {
        DB::table('pages')->insert([
            [
                'id' => 1,
                'name' => 'HOME',
                'slug' => '/',
                'tempname' => 'templates.basic.',
                'secs' => json_encode(["about","featured_room","service","faq","testimonial","blog","subscribe"]),
                'seo_content' => json_encode([
                    'image' => null,
                    'description' => 'Quibusdam amet non',
                    'social_title' => 'Consectetur ad dolo',
                    'social_description' => 'Maiores consequatur',
                    'keywords' => ['dsafas afsf','fdsafas']
                ]),
                'is_default' => 1,
                'created_at' => '2020-07-11 06:23:58',
                'updated_at' => '2024-06-11 02:57:42'
            ],
            [
                'id' => 4,
                'name' => 'Blog',
                'slug' => 'blog',
                'tempname' => 'templates.basic.',
                'secs' => null,
                'seo_content' => null,
                'is_default' => 1,
                'created_at' => '2020-10-22 01:14:43',
                'updated_at' => '2020-10-22 01:14:43'
            ],
            [
                'id' => 5,
                'name' => 'Contact',
                'slug' => 'contact',
                'tempname' => 'templates.basic.',
                'secs' => null,
                'seo_content' => null,
                'is_default' => 1,
                'created_at' => '2020-10-22 01:14:53',
                'updated_at' => '2022-06-28 01:09:20'
            ],
            [
                'id' => 17,
                'name' => 'Book Online',
                'slug' => 'book-online',
                'tempname' => 'templates.basic.',
                'secs' => null,
                'seo_content' => null,
                'is_default' => 1,
                'created_at' => '2022-06-02 10:10:32',
                'updated_at' => '2022-06-02 10:10:32'
            ],
            [
                'id' => 18,
                'name' => 'FAQs',
                'slug' => 'faq',
                'tempname' => 'templates.basic.',
                'secs' => json_encode(["faq"]),
                'seo_content' => null,
                'is_default' => 0,
                'created_at' => '2022-06-19 08:18:43',
                'updated_at' => '2022-06-19 08:18:52'
            ],
        ]);
    }
}