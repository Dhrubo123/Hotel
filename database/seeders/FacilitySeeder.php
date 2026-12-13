<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FacilitySeeder extends Seeder
{
    public function run()
    {
        DB::table('facilities')->insert([
            [
                'id' => 8,
                // 'language_id' => 7,
                'icon' => 'fas fa-swimmer',
                'title' => 'Relex Living',
                // 'text' => 'Dreat explorer of the truth, the master-builder of human happines one rejects, dislikes avoids',
                'created_at' => '2021-06-14 01:52:52'
            ],
            [
                'id' => 9,
                // 'language_id' => 7,
                'icon' => 'fas fa-shield-alt',
                'title' => 'High Security System',
                // 'text' => 'Procure him some great pleasure. To take a trivial example',
                'created_at' => '2021-06-14 01:53:15'
            ],
            [
                'id' => 10,
                // 'language_id' => 7,
                'icon' => 'far fa-calendar-alt',
                'title' => 'Such Events & Party',
                // 'text' => 'Libero tempore, cum soluta nobis est eligenoptio',
                'created_at' => '2021-06-14 01:53:30'
            ]
        ]);
    }
}
