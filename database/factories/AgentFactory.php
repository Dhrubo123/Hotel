<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class AgentFactory extends Factory
{
    public function definition(): array
    {
        $agentNames = [
            'Md Sohel',
            'Rakib Hasan',
            'Arman Hossain',
            'Jahid Islam',
            'Sabbir Ahmed',
            'Tanvir Chowdhury',
            'Imran Uddin',
            'Saiful Karim',
            'Mahmud Hasan',
            'Nayeem Rahman',
            'Faruk Mia',
            'Shamim Khan',
            'Jubayer Alam',
            'Rasel Ahmed',
            'Nasir Uddin',
            'Sharmin Akter',
            'Nusrat Jahan',
            'Rokeya Sultana',
            'Tahsin Kabir',
            'Faria Islam',
        ];

        $areas = [
            'Gulshan',
            'Banani',
            'Dhanmondi',
            'Uttara',
            'Mirpur',
            'Mohammadpur',
            'Agrabad',
            'Panchlaish',
            'Halishahar',
            'Kandirpar',
        ];

        return [
            'name'              => fake()->randomElement($agentNames),
            'phone'             => '01' . fake()->numberBetween(300000000, 999999999),
            'emirates_id'       => fake()->numerify('##########'),
            'permanent_address' => fake()->randomElement($areas) . ', House ' . fake()->numberBetween(1, 150),
            'photo'             => 'uploads/agents/default.png',
            'status'            => 1,
        ];
    }
}
