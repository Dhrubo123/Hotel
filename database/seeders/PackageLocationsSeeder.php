<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PackageLocationsSeeder extends Seeder
{
    public function run()
    {
        DB::table('package_locations')->insert([
            [
                'id' => 23,
                'language_id' => 7,
                'package_id' => 23,
                'name' => 'Hoboken, NJ, USA',
                'latitude' => 40.74526,
                'longitude' => 74.03478,
                'created_at' => '2021-06-13 11:09:34',
                'updated_at' => '2021-06-13 11:09:34'
            ],
            [
                'id' => 24,
                'language_id' => 7,
                'package_id' => 23,
                'name' => 'Port Hueneme, CA, the US',
                'latitude' => 34.15583,
                'longitude' => 119.20279,
                'created_at' => '2021-06-13 11:09:55',
                'updated_at' => '2021-06-13 11:09:55'
            ],
            [
                'id' => 25,
                'language_id' => 7,
                'package_id' => 23,
                'name' => 'Auburn, NY, USA',
                'latitude' => 42.93333,
                'longitude' => 76.56667,
                'created_at' => '2021-06-13 11:10:09',
                'updated_at' => '2021-06-13 11:10:09'
            ],
            [
                'id' => 26,
                'language_id' => 7,
                'package_id' => 23,
                'name' => 'Jamestown, NY, the US',
                'latitude' => 42.09555,
                'longitude' => -79.23861,
                'created_at' => '2021-06-13 11:10:29',
                'updated_at' => '2021-06-13 11:10:29'
            ]
        ]);
    }
}