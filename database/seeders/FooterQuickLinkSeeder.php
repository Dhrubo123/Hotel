<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FooterQuickLinkSeeder extends Seeder
{
    public function run()
    {
        DB::table('footer_quick_links')->insert([
            [
                'id'=>6,
                'language_id'=>7,
                'title'=>'About Us',
                'url'=>'http://localhost/hotelbooking/about-us',
                'serial_number'=>1,
                'created_at'=>'2021-06-14 02:47:42'
            ],
            [
                'id'=>7,
                'language_id'=>7,
                'title'=>'Terms & Conditions',
                'url'=>'http://localhost/hotelbooking/terms-&-conditions',
                'serial_number'=>2,
                'created_at'=>'2021-06-14 02:48:02'
            ]
        ]);
    }
}