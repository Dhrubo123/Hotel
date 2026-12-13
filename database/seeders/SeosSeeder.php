<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SeosSeeder extends Seeder
{
    public function run()
    {
        DB::table('seos')->insert([
            [
                'id' => 1,
                'language_id' => 7,
                'meta_keyword_home' => null,
                'meta_description_home' => null,
                'meta_keyword_blogs' => null,
                'meta_description_blogs' => null,
                'meta_keyword_contact_us' => null,
                'meta_description_contact_us' => null,
                'meta_keyword_gallery' => null,
                'meta_description_gallery' => null,
                'meta_keyword_rooms' => null,
                'meta_description_rooms' => null,
                'meta_keyword_services' => null,
                'meta_description_services' => null,
                'meta_keyword_packages' => null,
                'meta_description_packages' => null,
                'meta_keyword_error_page' => null,
                'meta_description_error_page' => null,
                'meta_keyword_registration' => null,
                'meta_description_registration' => null,
                'meta_keyword_login' => null,
                'meta_description_login' => null,
                'meta_keyword_forget_password' => null,
                'meta_description_forget_password' => null,
                'created_at' => '2022-11-02 03:18:47',
                'updated_at' => '2022-11-02 03:18:47',
                'meta_keyword_faq' => null,
                'meta_description_faq' => null,
            ]
        ]);
    }
}