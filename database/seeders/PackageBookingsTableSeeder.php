<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PackageBookingsTableSeeder extends Seeder
{
    public function run()
    {
        DB::table('package_bookings')->insert([
            [
                'id' => 20,
                'booking_number' => 1651920035,
                'user_id' => 23,
                'customer_name' => 'Md. Sadid Hasan Rakib',
                'customer_email' => 'sadid.hasan14@gmail.com',
                'customer_phone' => '01686321356',
                'package_id' => 22,
                'visitors' => 1,
                'subtotal' => 40.00,
                'discount' => 8.00,
                'grand_total' => 32.00,
                'currency_symbol' => '$',
                'currency_symbol_position' => 'left',
                'currency_text' => 'USD',
                'currency_text_position' => 'left',
                'payment_method' => 'Citibank',
                'gateway_type' => 'offline',
                'attachment' => null,
                'invoice' => '1651920035.pdf',
                'payment_status' => 0,
                'created_at' => '2022-05-07 04:40:35',
                'updated_at' => '2022-05-07 04:40:37',
            ],
            [
                'id' => 21,
                'booking_number' => 1651920155,
                'user_id' => 23,
                'customer_name' => 'Md. Sadid Hasan Rakib',
                'customer_email' => 'sadid.hasan14@gmail.com',
                'customer_phone' => '01686321356',
                'package_id' => 16,
                'visitors' => 6,
                'subtotal' => 240.00,
                'discount' => 0.00,
                'grand_total' => 240.00,
                'currency_symbol' => '$',
                'currency_symbol_position' => 'left',
                'currency_text' => 'USD',
                'currency_text_position' => 'left',
                'payment_method' => 'Bank of America',
                'gateway_type' => 'offline',
                'attachment' => '1651920155.jpeg',
                'invoice' => '1651920155.pdf',
                'payment_status' => 1,
                'created_at' => '2022-05-07 04:42:35',
                'updated_at' => '2022-05-07 04:52:37',
            ],
            [
                'id' => 22,
                'booking_number' => 1656486374,
                'user_id' => 23,
                'customer_name' => 'Md. Sadid Hasan Rakib',
                'customer_email' => 'user@gmail.com',
                'customer_phone' => '01686321356',
                'package_id' => 23,
                'visitors' => 3,
                'subtotal' => 200.00,
                'discount' => 20.00,
                'grand_total' => 180.00,
                'currency_symbol' => '$',
                'currency_symbol_position' => 'left',
                'currency_text' => 'USD',
                'currency_text_position' => 'left',
                'payment_method' => 'PayPal',
                'gateway_type' => 'online',
                'attachment' => null,
                'invoice' => '1656486374.pdf',
                'payment_status' => 1,
                'created_at' => '2022-06-29 01:06:14',
                'updated_at' => '2022-06-29 01:06:29',
            ],
        ]);
    }
}