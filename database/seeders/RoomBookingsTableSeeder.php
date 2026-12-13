<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoomBookingsTableSeeder extends Seeder
{
    public function run()
    {
        DB::table('room_bookings')->insert([
            [
                'id' => 184,
                'booking_number' => 1656586109,
                'user_id' => 23,
                'customer_name' => 'Md. Sadid Hasan Rakib',
                'customer_email' => 'sadid.hasan14@gmail.com',
                'customer_phone' => '01686321356',
                'room_id' => 31,
                'arrival_date' => '2022-07-09',
                'departure_date' => '2022-07-15',
                'guests' => 2,
                'subtotal' => 480.00,
                'discount' => 0.00,
                'grand_total' => 480.00,
                'currency_symbol' => '$',
                'currency_symbol_position' => 'left',
                'currency_text' => 'USD',
                'currency_text_position' => 'left',
                'payment_method' => 'Mollie',
                'gateway_type' => 'online',
                'attachment' => null,
                'invoice' => '1656586109.pdf',
                'payment_status' => 1,
                'created_at' => '2022-06-30 04:48:29',
                'updated_at' => '2022-06-30 04:48:39'
            ],
            [
                'id' => 185,
                'booking_number' => 1656586196,
                'user_id' => 23,
                'customer_name' => 'Md. Sadid Hasan Rakib',
                'customer_email' => 'sadid.hasan14@gmail.com',
                'customer_phone' => '01686321356',
                'room_id' => 32,
                'arrival_date' => '2022-07-20',
                'departure_date' => '2022-07-25',
                'guests' => 1,
                'subtotal' => 100.00,
                'discount' => 30.00,
                'grand_total' => 70.00,
                'currency_symbol' => '$',
                'currency_symbol_position' => 'left',
                'currency_text' => 'USD',
                'currency_text_position' => 'left',
                'payment_method' => 'Mollie',
                'gateway_type' => 'online',
                'attachment' => null,
                'invoice' => '1656586196.pdf',
                'payment_status' => 1,
                'created_at' => '2022-06-30 04:49:56',
                'updated_at' => '2022-06-30 04:50:06'
            ],
            [
                'id' => 186,
                'booking_number' => 1656776690,
                'user_id' => null,
                'customer_name' => 'Samiul Alim Pratik',
                'customer_email' => 'pratik.anwar@gmail.com',
                'customer_phone' => '3243263413',
                'room_id' => 33,
                'arrival_date' => '2022-07-14',
                'departure_date' => '2022-07-22',
                'guests' => 2,
                'subtotal' => 560.00,
                'discount' => 60.00,
                'grand_total' => 500.00,
                'currency_symbol' => '$',
                'currency_symbol_position' => 'left',
                'currency_text' => 'USD',
                'currency_text_position' => 'left',
                'payment_method' => 'PayPal',
                'gateway_type' => 'online',
                'attachment' => null,
                'invoice' => '1656776690.pdf',
                'payment_status' => 1,
                'created_at' => '2022-07-02 09:44:50',
                'updated_at' => '2022-07-02 09:44:52'
            ],
            [
                'id' => 187,
                'booking_number' => 1656777285,
                'user_id' => 23,
                'customer_name' => 'Md. Sadid Hasan Rakib',
                'customer_email' => 'geniustest11@gmail.com',
                'customer_phone' => '01686321356',
                'room_id' => 34,
                'arrival_date' => '2022-07-21',
                'departure_date' => '2022-07-29',
                'guests' => 2,
                'subtotal' => 640.00,
                'discount' => 0.00,
                'grand_total' => 640.00,
                'currency_symbol' => '$',
                'currency_symbol_position' => 'left',
                'currency_text' => 'USD',
                'currency_text_position' => 'left',
                'payment_method' => 'PayPal',
                'gateway_type' => 'online',
                'attachment' => null,
                'invoice' => '1656777285.pdf',
                'payment_status' => 1,
                'created_at' => '2022-07-02 09:54:45',
                'updated_at' => '2022-07-02 09:56:07'
            ]
        ]);
    }
}