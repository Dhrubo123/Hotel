<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PackageContentsSeeder extends Seeder
{
    public function run()
    {
        DB::table('package_contents')->insert([

            [
                'id' => 32,
                'language_id' => 7,
                'package_category_id' => 10,
                'package_id' => 15,
                'title' => 'USA - Western Wonders (Cosmos)',
                'slug' => 'usa---western-wonders-(cosmos)',
                'description' => '<p>Lorem ipsum sample description...</p>',
                'meta_keywords' => null,
                'meta_description' => null,
                'created_at' => '2021-06-13 09:34:54',
                'updated_at' => '2021-06-13 09:34:54'
            ],

            [
                'id' => 33,
                'language_id' => 8,
                'package_category_id' => 13,
                'package_id' => 15,
                'title' => 'الولايات المتحدة الأمريكية - عجائب الدنيا الغربية (كوزموس)',
                'slug' => 'الولايات-المتحدة-الأمريكية---عجائب-الدنيا-الغربية-(كوزموس)',
                'description' => '<p>Arabic description content...</p>',
                'meta_keywords' => null,
                'meta_description' => null,
                'created_at' => '2021-06-13 09:34:54',
                'updated_at' => '2021-06-13 09:34:54'
            ],

            [
                'id' => 34,
                'language_id' => 7,
                'package_category_id' => 9,
                'package_id' => 16,
                'title' => 'Grand Bargain Tour Of USA (Holiday Saving Account)',
                'slug' => 'grand-bargain-tour-of-usa-(holiday-saving-account)',
                'description' => '<p>Lorem ipsum description...</p>',
                'meta_keywords' => null,
                'meta_description' => null,
                'created_at' => '2021-06-13 09:42:03',
                'updated_at' => '2021-06-13 09:42:03'
            ]

        ]);
    }
}