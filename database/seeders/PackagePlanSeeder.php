<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PackagePlanSeeder extends Seeder
{
    public function run()
    {
        DB::table('package_plans')->insert([

            [
                'id' => 19,
                'language_id' => 7,
                'package_id' => 15,
                'day_number' => 1,
                'start_time' => null,
                'end_time' => null,
                'title' => 'Lorem Ipsum is simply dummy',
                'plan' => '<p><strong>Lorem Ipsum</strong> is simply dummy text of the printing and typesetting industry.</p>',
                'created_at' => '2021-06-13 09:35:34',
                'updated_at' => '2021-06-13 09:35:34'
            ],

            [
                'id' => 20,
                'language_id' => 7,
                'package_id' => 15,
                'day_number' => 2,
                'start_time' => null,
                'end_time' => null,
                'title' => 'long established fact that a reader',
                'plan' => '<p>Long established fact that a reader will be distracted by readable content.</p>',
                'created_at' => '2021-06-13 09:36:07',
                'updated_at' => '2021-06-13 09:36:07'
            ],

            [
                'id' => 21,
                'language_id' => 7,
                'package_id' => 15,
                'day_number' => 3,
                'start_time' => null,
                'end_time' => null,
                'title' => 'There are many variations of passages',
                'plan' => '<p>There are many variations of passages of Lorem Ipsum available.</p>',
                'created_at' => '2021-06-13 09:36:30',
                'updated_at' => '2021-06-13 09:36:30'
            ],

            [
                'id' => 22,
                'language_id' => 7,
                'package_id' => 16,
                'day_number' => null,
                'start_time' => '10:00 AM',
                'end_time' => '11:00 AM',
                'title' => 'randomised words',
                'plan' => '<p>Randomised words which do not look believable.</p>',
                'created_at' => '2021-06-13 09:43:03',
                'updated_at' => '2021-06-13 09:43:03'
            ],

            [
                'id' => 23,
                'language_id' => 7,
                'package_id' => 16,
                'day_number' => null,
                'start_time' => '12:00 PM',
                'end_time' => '2:30 PM',
                'title' => 'Richard McClintock',
                'plan' => '<p>Richard McClintock, a Latin professor at Hampden-Sydney College.</p>',
                'created_at' => '2021-06-13 09:43:31',
                'updated_at' => '2021-06-13 09:43:31'
            ],

        ]);
    }
}