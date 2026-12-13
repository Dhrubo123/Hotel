<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Building;
use App\Models\Room;
use App\Models\Owner;
use App\Models\Agent;

class RoomsTableSeeder extends Seeder
{
    public function run(): void
    {
        $patterns = [
            '100A',
            '100B',
            '100C',
            '101A',
            '101B',
            '102A',
            '103A',
            '103B',
            '104A',
            '104B',
        ];

        $buildings = Building::all();

        foreach ($buildings as $building) {

            foreach ($patterns as $roomNo) {

                Room::factory()->create([
                    'building_id' => $building->id,
                    'owner_id'    => Owner::inRandomOrder()->value('id'),
                    'agent_id'    => Agent::inRandomOrder()->value('id'),
                    'room_number' => $roomNo,
                    'flat_name'   => 'Flat ' . $roomNo,
                ]);
            }
        }
    }
}
