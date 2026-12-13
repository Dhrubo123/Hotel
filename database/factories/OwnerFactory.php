<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class OwnerFactory extends Factory
{
    public function definition(): array
    {
        $ownerNames = [
            'Md Rahman',
            'Abdul Karim',
            'Mohammad Ali',
            'Nur Alam',
            'Jahid Hasan',
            'Tanvir Ahmed',
            'Sabbir Hossain',
            'Fahim Chowdhury',
            'Imran Kabir',
            'Rakib Uddin',
            'Shamim Mia',
            'Saiful Islam',
            'Arif Hasan',
            'Nasir Uddin',
            'Mizanur Rahman',
            'Farzana Akter',
            'Nusrat Jahan',
            'Sharmin Sultana',
            'Rokeya Begum',
            'Tahmina Yasmin',
        ];

        $areas = [
            'Gulshan',
            'Banani',
            'Dhanmondi',
            'Uttara',
            'Mirpur',
            'Agrabad',
            'Panchlaish',
            'Zindabazar',
            'Kandirpar',
            'Sonadanga',
        ];

        $name = fake()->randomElement($ownerNames);

        return [
            'owner_name'  => $name,
            'phone'       => '01' . fake()->numberBetween(300000000, 999999999),
            'email'       => fake()->unique()->userName . '@gmail.com',
            'emirates_id' => fake()->numerify('##########'),
            'address'     => fake()->randomElement($areas) . ', House ' . fake()->numberBetween(1, 150),
            'photo'       => 'uploads/owners/default.png',
            'status'      => 1,
        ];
    }
}
