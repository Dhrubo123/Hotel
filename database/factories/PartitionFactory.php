<?php

namespace Database\Factories;

use App\Models\Partition;
use App\Models\Room;
use Illuminate\Database\Eloquent\Factories\Factory;

class PartitionFactory extends Factory
{
    protected $model = Partition::class;

    public function definition()
    {
        $faker = \Faker\Factory::create('ar_AE');
        return [
            'partition_name' => $this->faker->randomElement(['Bed A', 'Bed B', 'Bed C', ' Bed D', 'Partition 1', 'Partition 2']),
            'total_area'   => $faker->numberBetween(500, 10000),
            'rent_rate'    => $faker->numberBetween(2000, 500000),
            'service_rate' => $faker->numberBetween(100, 20000),
            'status'         => 1,
        ];
    }
}
