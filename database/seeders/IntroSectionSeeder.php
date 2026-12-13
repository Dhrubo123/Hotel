<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class IntroSectionSeeder extends Seeder
{
    public function run()
    {
        DB::table('intro_sections')->insert([
            [
                'id' => 4,
                'language_id' => 7,
                'intro_img' => '1623596538.jpg',
                'intro_primary_title' => 'About Us',
                'intro_secondary_title' => 'Welcome To Hotelia Modern Hotel Room Sells Services',
                'intro_text' => 'But I must explain to you how all this mistaken idea denouncing pleasure and praising pain was born...',
                'created_at' => '2021-06-13 09:02:18',
                'updated_at' => '2021-06-13 09:02:18'
            ],
            [
                'id' => 5,
                'language_id' => 8,
                'intro_img' => '1623661054.jpg',
                'intro_primary_title' => 'معلومات عنا',
                'intro_secondary_title' => 'مرحبًا بكم في غرفة فندق Hotelia الحديثة التي تبيع الخدمات',
                'intro_text' => 'لكن يجب أن أشرح لك كيف ولدت كل هذه الفكرة الخاطئة...',
                'created_at' => '2021-06-14 02:57:34',
                'updated_at' => '2021-06-14 02:57:34'
            ]
        ]);
    }
}
