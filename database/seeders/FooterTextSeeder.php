<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FooterTextSeeder extends Seeder
{
    public function run()
    {
        DB::table('footer_texts')->insert([
            [
                'id'=>3,
                'language_id'=>7,
                'about_company'=>'Lorem Ipsum is simply dummy text of the printing and typesetting industry.',
                'copyright_text'=>'Copyright ©2022. All Rights Reserved.',
                'created_at'=>'2021-06-14 02:52:06'
            ]
        ]);
    }
}
