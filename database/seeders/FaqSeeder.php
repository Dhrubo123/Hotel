<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FaqSeeder extends Seeder
{
    public function run()
    {
        DB::table('faqs')->insert([
            [
                'id'=>8,
                'language_id'=>7,
                'question'=>'Do you offer handicapped rooms?',
                'answer'=>'Yes, some Dorint Hotels have handicapped rooms with appropriate accessible equipment.',
                'serial_number'=>1,
                'created_at'=>'2021-06-14 01:36:15'
            ],
            [
                'id'=>9,
                'language_id'=>7,
                'question'=>'Is parking available at the hotel?',
                'answer'=>'All Dorint Hotels have sufficient parking spaces.',
                'serial_number'=>2,
                'created_at'=>'2021-06-14 01:36:27'
            ]
        ]);
    }
}
