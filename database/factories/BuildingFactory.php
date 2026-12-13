<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class BuildingFactory extends Factory
{
    public function definition(): array
    {
        $cities = [
            ['city' => 'Dhaka',        'division' => 'Dhaka',       'zip' => '1200'],
            ['city' => 'Chattogram',  'division' => 'Chattogram',  'zip' => '4000'],
            ['city' => 'Sylhet',       'division' => 'Sylhet',      'zip' => '3100'],
            ['city' => 'Khulna',       'division' => 'Khulna',      'zip' => '9000'],
            ['city' => 'Rajshahi',     'division' => 'Rajshahi',    'zip' => '6000'],
            ['city' => 'Barishal',     'division' => 'Barishal',    'zip' => '8200'],
            ['city' => 'Rangpur',      'division' => 'Rangpur',     'zip' => '5400'],
            ['city' => 'Mymensingh',   'division' => 'Mymensingh',  'zip' => '2200'],
            ['city' => 'Cumilla',      'division' => 'Chattogram',  'zip' => '3500'],
            ['city' => 'Cox\'s Bazar', 'division' => 'Chattogram',  'zip' => '4700'],
        ];

        $buildingNames = [
            'Jamuna Future Tower',
            'Bashundhara Business Center',
            'Akij Corporate Plaza',
            'Square Heights',
            'PRAN Trade Center',
            'ACI Tower',
            'Navana Skyline',
            'Concord Landmark',
            'Rangs Arcade',
            'Sheltech Square',
            'Anwar Landmark',
            'City Group Tower',
            'DBL Business Hub',
            'Meghna Corporate Center',
            'Edison Heights',
        ];

        $streets = [
            'Gulshan Avenue',
            'Banani Road 11',
            'Agrabad Commercial Area',
            'Zindabazar Road',
            'KDA Avenue',
            'Shaheb Bazar',
            'Sadar Road',
            'Station Road',
            'Kandirpar',
            'Main Road',
        ];

        $location = fake()->randomElement($cities);

        return [
            'name'      => fake()->unique()->randomElement($buildingNames),
            'code'      => 'BLD-' . strtoupper(Str::random(6)),
            'address'   => fake()->randomElement($streets) . ', House ' . fake()->numberBetween(1, 150),
            'city'      => $location['city'],
            'division'  => $location['division'],
            'zip'       => $location['zip'],
            'country'   => 'Bangladesh',
            'status'    => 1,
        ];
    }
}
