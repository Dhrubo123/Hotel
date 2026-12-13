<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BlogContentSeeder extends Seeder
{
    public function run()
    {
        DB::table('blog_contents')->insert([

            [
                'id' => 23,
                'language_id' => 7,
                'blog_category_id' => 9,
                'blog_id' => 11,
                'title' => "IT’S HERE: The Hotel Chocolat Easter Range 2021!",
                'slug' => "its-here-the-hotel-chocolat-easter-range-2021",
                'content' => "<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Hotel chocolate Easter range content example.</p>",
                'meta_keywords' => null,
                'meta_description' => null,
                'created_at' => '2021-06-14 00:19:56',
                'updated_at' => '2021-06-14 00:19:56'
            ],

            [
                'id' => 24,
                'language_id' => 8,
                'blog_category_id' => 12,
                'blog_id' => 11,
                'title' => "إنه هنا: فندق شوكولاتة عيد الفصح 2021!",
                'slug' => "انه-هنا-فندق-شوكولاتة-عيد-الفصح-2021",
                'content' => "<p>مثال على محتوى مدونة باللغة العربية.</p>",
                'meta_keywords' => null,
                'meta_description' => null,
                'created_at' => '2021-06-14 00:19:56',
                'updated_at' => '2021-06-14 00:19:56'
            ],

            [
                'id' => 25,
                'language_id' => 7,
                'blog_category_id' => 9,
                'blog_id' => 12,
                'title' => "World’s Best Virgin Pina Colada Recipe!",
                'slug' => "worlds-best-virgin-pina-colada-recipe",
                'content' => "<p>Sample English blog content for pina colada recipe.</p>",
                'meta_keywords' => null,
                'meta_description' => null,
                'created_at' => '2021-06-14 00:23:14',
                'updated_at' => '2021-06-14 00:23:14'
            ],

            [
                'id' => 26,
                'language_id' => 8,
                'blog_category_id' => 12,
                'blog_id' => 12,
                'title' => "أفضل وصفة في العالم لفيرجن بينا كولادا!",
                'slug' => "افضل-وصفة-فيرجن-بينا-كولادا",
                'content' => "<p>مثال على وصفة بينا كولادا باللغة العربية.</p>",
                'meta_keywords' => null,
                'meta_description' => null,
                'created_at' => '2021-06-14 00:23:14',
                'updated_at' => '2021-06-14 00:23:14'
            ],

        ]);
    }
}