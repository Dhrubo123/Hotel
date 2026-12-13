<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LanguageSeeder extends Seeder
{
    public function run()
    {
        DB::table('languages')->insert([
            [
                'id' => 7,
                'name' => 'English',
                'code' => 'en',
                'direction' => 0,
                'is_default' => 1,
                'created_at' => '2021-06-13 08:09:43',
                'updated_at' => '2022-11-24 01:34:45',
            ],
            [
                'id' => 8,
                'name' => 'عربى',
                'code' => 'ar',
                'direction' => 1,
                'is_default' => 0,
                'created_at' => '2021-06-13 08:30:20',
                'updated_at' => '2022-11-24 01:34:45',
            ],
        ]);
    }
}