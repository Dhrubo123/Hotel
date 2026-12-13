<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HeroStaticSeeder extends Seeder
{
    public function run()
    {
        DB::table('hero_statics')->insert([
            [
                'id'=>4,
                'language_id'=>7,
                'img'=>'1635133170.jpg',
                'title'=>'Welcome to Hotelia',
                'subtitle'=>'Luxury Living',
                'btn_name'=>'Get Started',
                'btn_url'=>'http://example.com/',
                'created_at'=>'2021-06-14 04:21:21'
            ]
        ]);
    }
}
