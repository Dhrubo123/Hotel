<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PackageCouponsSeeder extends Seeder
{
    public function run()
    {
        DB::table('package_coupons')->insert([
            [
                'id' => 2,
                'name' => 'Eid Sale',
                'code' => 'eid2022',
                'type' => 'fixed',
                'value' => 20.00,
                'start_date' => '2022-06-01',
                'end_date' => '2022-07-15',
                'serial_number' => 1,
                'packages' => json_encode(["18","20","22"]),
                'created_at' => '2022-04-30 23:33:50',
                'updated_at' => '2022-07-02 00:37:18'
            ]
        ]);
    }
}