<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolesTableSeeder extends Seeder
{
    public function run()
    {
        DB::table('roles')->insert([
            [
                'id' => 3,
                'name' => 'Super Admin',
                'permissions' => '["Dashboard","Rooms Management","Room Bookings","Packages Management","Package Bookings","Home Page Sections","Footer","Services Management","Blogs Management","Gallery Management","FAQ Management","Custom Pages","Announcement Popup","Users Management","Payment Gateways","Theme & Home","Menu Builder","Settings","Language Management","Admins Management","Sitemap"]',
                'created_at' => '2019-10-04 02:52:29',
                'updated_at' => '2021-06-16 10:11:25'
            ]
        ]);
    }
}