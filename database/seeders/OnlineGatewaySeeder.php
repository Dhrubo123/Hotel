<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OnlineGatewaySeeder extends Seeder
{
    public function run()
    {
        DB::table('online_gateways')->insert([
            [
                'id' => 1,
                'name' => 'PayPal',
                'keyword' => 'paypal',
                'information' => '{"sandbox_status":"1","client_id":"","client_secret":""}',
                'status' => 1
            ],
            [
                'id' => 2,
                'name' => 'Stripe',
                'keyword' => 'stripe',
                'information' => '{"key":"","secret":""}',
                'status' => 1
            ],
            [
                'id' => 3,
                'name' => 'Instamojo',
                'keyword' => 'instamojo',
                'information' => '{"sandbox_status":"1","instamojo_key":"","instamojo_token":""}',
                'status' => 1
            ],
            [
                'id' => 4,
                'name' => 'Paystack',
                'keyword' => 'paystack',
                'information' => '{"paystack_key":"","paystack_email":""}',
                'status' => 1
            ],
            [
                'id' => 5,
                'name' => 'Flutterwave',
                'keyword' => 'flutterwave',
                'information' => '{"flutterwave_public_key":"","flutterwave_secret_key":""}',
                'status' => 1
            ],
            [
                'id' => 6,
                'name' => 'Razorpay',
                'keyword' => 'razorpay',
                'information' => '{"razorpay_key":"","razorpay_secret":""}',
                'status' => 1
            ],
            [
                'id' => 7,
                'name' => 'MercadoPago',
                'keyword' => 'mercadopago',
                'information' => '{"sandbox_status":"1","mercadopago_token":""}',
                'status' => 1
            ],
            [
                'id' => 8,
                'name' => 'Mollie',
                'keyword' => 'mollie',
                'information' => '{"mollie_key":""}',
                'status' => 1
            ],
            [
                'id' => 9,
                'name' => 'Paytm',
                'keyword' => 'paytm',
                'information' => '{"environment":"local","merchant_key":"","merchant_mid":"","merchant_website":"WEBSTAGING","industry":"Retail"}',
                'status' => 1
            ],
        ]);
    }
}