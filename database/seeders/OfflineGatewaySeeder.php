<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class OfflineGatewaySeeder extends Seeder
{
    public function run()
    {
        DB::table('offline_gateways')->insert([
            [
                'id' => 1,
                'name' => 'Citibank',
                'short_description' => 'A pioneer of both the credit card industry and automated teller machines.',
                'instructions' => '<p>Bank transfer instructions here</p>',
                'room_booking_status' => 1,
                'attachment_status' => 0,
                'serial_number' => 1
            ],
            [
                'id' => 2,
                'name' => 'Bank of America',
                'short_description' => 'Bank of America has 4,265 branches in the country.',
                'instructions' => '<p>Bank transfer instructions here</p>',
                'room_booking_status' => 1,
                'attachment_status' => 1,
                'serial_number' => 2
            ]
        ]);
    }
}
