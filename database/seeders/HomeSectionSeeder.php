<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HomeSectionSeeder extends Seeder
{
    public function run()
    {
        DB::table('home_sections')->insert([
            [
                'id'=>1,
                'search_section'=>1,
                'intro_section'=>1,
                'featured_rooms_section'=>1,
                'featured_services_section'=>1,
                'faq_section'=>1,
                'statistics_section'=>1,
                'video_section'=>1,
                'featured_package_section'=>1,
                'facilities_section'=>1,
                'testimonials_section'=>1,
                'blogs_section'=>1,
                'brand_section'=>1,
                'top_footer_section'=>1,
                'copyright_section'=>1
            ]
        ]);
    }
}
