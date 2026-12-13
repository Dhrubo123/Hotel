<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CookieAlertSeeder extends Seeder
{
    public function run()
    {
        DB::table('cookie_alerts')->insert([
            [
                'id' => 1,
                'language_id' => 7,
                'cookie_alert_status' => 1,
                'cookie_alert_btn_text' => 'I Agree',
                'cookie_alert_text' => '<p>We use cookies to give you the best online experience.<br>By continuing to browse the site you are agreeing to our use of cookies.<br></p>',
                'created_at' => '2022-11-02 01:30:03',
                'updated_at' => '2022-11-02 02:07:32'
            ]
        ]);
    }
}