<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class TenantFactory extends Factory
{
    public function definition(): array
    {
        $tenantNames = [
            'Md Hasan',
            'Rakib Hossain',
            'Siam Ahmed',
            'Jannat Akter',
            'Nusrat Jahan',
            'Fahim Rahman',
            'Sabbir Khan',
            'Tanvir Islam',
            'Mim Akter',
            'Sharif Uddin',
            'Saad Chowdhury',
            'Nayeem Hasan',
            'Farzana Yasmin',
            'Tanjila Sultana',
            'Arif Mahmud',
            'Nafisa Rahman',
            'Mahin Islam',
            'Shakib Ahmed',
            'Raisa Karim',
            'Imran Kabir',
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

        $nationalities = [
            'Bangladeshi',
            'Indian',
            'Pakistani',
            'Nepali',
            'Sri Lankan',
            'Malaysian',
            'Indonesian',
        ];

        return [
            'tenant_name'       => fake()->randomElement($tenantNames),
            'phone'             => '01' . fake()->numberBetween(300000000, 999999999),
            'email'             => fake()->unique()->userName . '@gmail.com',
            'emirates_id'       => fake()->numerify('###########'),
            'emirates_image'    => 'uploads/tenants/emirates-default.png',
            'passport_number'   => strtoupper(fake()->bothify('??######')),
            'passport_image'    => 'uploads/tenants/passport-default.png',
            'nationality'       => fake()->randomElement($nationalities),
            'permanent_address' => fake()->randomElement($areas) . ', House ' . fake()->numberBetween(1, 150),
            'photo'             => 'uploads/tenants/default.png',
            'status'            => 1,
        ];
    }
}
