<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class IntroCountInfoSeeder extends Seeder
{
    public function run()
    {
        DB::table('intro_count_infos')->insert([
            [
                'id'=>12,
                'language_id'=>7,
                'icon'=>'far fa-building',
                'title'=>'Luxury Rooms',
                'amount'=>506,
                'serial_number'=>1,
                'created_at'=>'2021-06-13 09:03:01'
            ]
        ]);
    }
}