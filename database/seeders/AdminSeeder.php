<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run()
    {
        DB::table('admins')->insert([
            [
                'id' => 1,
                'role_id' => null,
                'first_name' => 'John',
                'last_name' => 'Doe',
                'image' => '1623739817.jpg',
                'username' => 'admin',
                'email' => 'admin@gmail.com',
                'password' => Hash::make('admin'),
                'status' => 1,
                'created_at' => null,
                'updated_at' => '2021-06-15 00:50:17',
            ]
        ]);
    }
}