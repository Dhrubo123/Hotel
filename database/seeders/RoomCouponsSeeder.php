<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoomCouponsSeeder extends Seeder
{
    public function run()
    {
        DB::table('room_coupons')->insert([
            'id' => 1,
            'name' => 'Eid Offer',
            'code' => 'save30',
            'type' => 'fixed',
            'value' => 30.00,
            'start_date' => '2022-04-25',
            'end_date' => '2022-09-24',
            'serial_number' => 1,
            'rooms' => json_encode(["32","33"]), // store as JSON string
            'created_at' => '2022-04-28 00:55:49',
            'updated_at' => '2022-07-02 01:36:35',
        ]);
    }
}