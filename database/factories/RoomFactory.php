<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Owner;
use App\Models\Agent;
use App\Models\Building;
use App\Models\Partition;

class RoomFactory extends Factory
{
    public function definition(): array
    {
        // FIX: Use fake() instead of undefined $faker
        $startDate = fake()->date();

        return [
            'flat_name'            => 'Flat ' . fake()->unique()->numberBetween(100, 999),
            'room_number'          => fake()->numberBetween(100, 999) . fake()->randomLetter(),

            'total_area'           => fake()->numberBetween(500, 10000),
            'rent_rate'            => fake()->numberBetween(2000, 500000),
            'service_rate'         => fake()->numberBetween(100, 20000),

            'agreement_start_date' => $startDate,
            'agreement_end_date'   => \Carbon\Carbon::parse($startDate)->addDays(90)->format('Y-m-d'),

            // FIX: Use fake() instead of $faker
            'meter_name'           => 'Meter ' . fake()->randomNumber(3),
            'general_meter'        => fake()->bothify('GM-') . fake()->numberBetween(100, 500),
            'main_meter'           => fake()->bothify('MM-') . fake()->numberBetween(100, 500),

            'owner_id'             => Owner::inRandomOrder()->value('id'),
            'agent_id'             => Agent::inRandomOrder()->value('id'),
            'building_id'          => Building::inRandomOrder()->value('id'),

            // FIX: Randomize partition status (50% chance of being 1 or 0)
            'is_partitioned'       => fake()->randomElement([0, 1]),
            'status'               => 1,
        ];
    }

    public function configure()
    {
        return $this->afterCreating(function ($room) {

            // This will now only run if the randomizer above picked '1'
            if ($room->is_partitioned) {

                $parts = ['A', 'B', 'C'];

                foreach ($parts as $index => $letter) {
                    Partition::create([
                        'room_id'        => $room->id,
                        'partition_name' => 'Partition ' . $letter,
                        'total_area'     => fake()->numberBetween(80, 250),
                        'rent_rate'      => fake()->numberBetween(3000, 15000),
                        'service_rate'   => fake()->numberBetween(300, 1500),
                        'status'         => 1,
                    ]);
                }
            }
        });
    }
}
