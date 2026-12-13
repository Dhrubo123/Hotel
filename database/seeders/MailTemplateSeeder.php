<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class MailTemplateSeeder extends Seeder
{
    public function run()
    {
        DB::table('mail_templates')->insert([
            [
                'id' => 1,
                'mail_type' => 'room_booking',
                'mail_subject' => 'Confirmation of Room Booking',
                'mail_body' => '<p>Dear {customer_name}</p>'
            ],
            [
                'id' => 3,
                'mail_type' => 'package_booking',
                'mail_subject' => 'Confirmation of Package Booking',
                'mail_body' => '<p>Dear {customer_name}</p>'
            ],
            [
                'id' => 4,
                'mail_type' => 'verify_email',
                'mail_subject' => 'Verify Your Email Address',
                'mail_body' => '<p>Dear {username}</p>'
            ],
            [
                'id' => 5,
                'mail_type' => 'reset_password',
                'mail_subject' => 'Recover Password of Your Account',
                'mail_body' => '<p>Hi {customer_name}</p>'
            ],
            [
                'id' => 6,
                'mail_type' => 'payment_cancelled',
                'mail_subject' => 'Booking Request is Rejected',
                'mail_body' => '<p>Dear {customer_name}</p>'
            ],
            [
                'id' => 7,
                'mail_type' => 'payment_received',
                'mail_subject' => 'Confirmation of Payment Received',
                'mail_body' => '<p>Dear {customer_name}</p>'
            ]
        ]);
    }
}
