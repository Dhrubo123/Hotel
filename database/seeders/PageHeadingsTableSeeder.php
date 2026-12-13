<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PageHeadingsTableSeeder extends Seeder
{
    public function run()
    {
        DB::table('page_headings')->insert([
            [
                'id' => 3,
                'language_id' => 7,
                'blogs_title' => 'Blog',
                'contact_us_title' => 'Contact Us',
                'faqs_title' => 'FAQs',
                'gallery_title' => 'Gallery',
                'rooms_title' => 'Rooms',
                'services_title' => 'Services',
                'packages_title' => 'Packages',
                'error_page_title' => '404',
                'created_at' => '2021-06-14 04:12:25',
                'updated_at' => '2022-11-02 03:18:28',
            ],
            [
                'id' => 4,
                'language_id' => 8,
                'blogs_title' => 'المدونات',
                'contact_us_title' => 'اتصل بنا',
                'faqs_title' => 'أسئلة وأجوبة',
                'gallery_title' => 'صالة عرض',
                'rooms_title' => 'غرف',
                'services_title' => 'خدمات',
                'packages_title' => 'الحزم',
                'error_page_title' => '404 غير موجود',
                'created_at' => '2021-06-14 04:13:43',
                'updated_at' => '2021-06-14 04:13:59',
            ],
        ]);
    }
}