<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GuestSeeder extends Seeder
{
    public function run()
    {
        DB::table('guests')->insert([
            [
                'id'=>3,
                'endpoint'=>'https://wns2-sg2p.notify.windows.com/example',
                'created_at'=>'2022-04-27 21:59:46'
            ]
        ]);
    }
}
