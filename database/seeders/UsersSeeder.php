<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'id' => 23,
            'firstname' => 'Admin',
            'lastname' => 'User',
            'username' => 'admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('12345678'),

            'dial_code' => '+880',
            'country_code' => 'BD',
            'mobile' => '01700000000',

            'country_name' => 'Bangladesh',
            'city' => 'Dhaka',
            'state' => 'Dhaka',
            'zip' => '1200',
            'address' => 'Demo Address',

            'status' => 1,
            'ev' => 1,
            'sv' => 1,
            'profile_complete' => 1,

            'ver_code' => null,
            'ver_code_send_at' => null,

            'tsc' => null,
            'ban_reason' => null,

            'provider' => null,
            'provider_id' => null,
        ]);
    }
}
