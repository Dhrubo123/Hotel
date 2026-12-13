<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoomReviewsSeeder extends Seeder
{
    public function run()
    {
        DB::table('room_reviews')->insert([
            'id' => 1,
            'user_id' => 23,
            'room_id' => 32,
            'rating' => 4,
            'comment' => 'Great Service. Will book again',
            'created_at' => '2021-12-22 02:48:48',
            'updated_at' => '2021-12-22 02:48:48',
        ]);
    }
}