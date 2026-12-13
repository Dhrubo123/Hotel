<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HeroSliderSeeder extends Seeder
{
    public function run()
    {
        DB::table('hero_sliders')->insert([
            [
                'id'=>16,
                'language_id'=>7,
                'img'=>'1623595517.jpg',
                'title'=>'Welcome to Hotelia',
                'subtitle'=>'Luxury Living',
                'btn_name'=>'get started',
                'btn_url'=>'http://example.com/',
                'serial_number'=>1,
                'created_at'=>'2021-06-13 08:45:17'
            ]
        ]);
    }
}
