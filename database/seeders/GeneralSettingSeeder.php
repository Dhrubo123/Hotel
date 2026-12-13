<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\GeneralSetting;

class GeneralSettingSeeder extends Seeder
{
    public function run(): void
    {
        GeneralSetting::create([
            'site_name' => 'Viser Hotel',
            'cur_text' => 'USD',
            'cur_sym' => '$',

            'email_from' => 'info@viserlab.com',
            'email_from_name' => 'Viseradmin',

            'email_template' => '<h1>Hello {{fullname}}</h1><p>{{message}}</p>',
            'sms_template' => 'hi {{fullname}} ({{username}}), {{message}}',
            'sms_from' => 'Viser Admin',

            'base_color' => 'ab8a62',

            'mail_config' => json_encode(['name' => 'php']),
            'sms_config' => json_encode([]),
            'firebase_config' => json_encode([]),

            'global_shortcodes' => json_encode([
                'site_name' => 'W3 Hotel',
                'site_currency' => 'USD',
                'currency_symbol' => '$'
            ]),

            'kv' => 0,
            'ev' => 1,
            'en' => 1,
            'sv' => 1,
            'sn' => 0,
            'pn' => 0,

            'tax' => 10,
            'tax_name' => 'Tax',

            'multi_language' => 1,
            'maintenance_mode' => 0,
            'force_ssl' => 0,
            'secure_password' => 0,
            'agree' => 1,
            'registration' => 1,

            'active_template' => 'basic',

            'socialite_credentials' => json_encode([]),

            'system_customized' => 0,
            'paginate_number' => 20,
            'currency_format' => 1,

            'checkin_time' => '23:00:00',
            'checkout_time' => '10:00:00',

            'upcoming_checkin_days' => 3,
            'upcoming_checkout_days' => 5,

            'available_version' => '3.0',
        ]);
    }
}
