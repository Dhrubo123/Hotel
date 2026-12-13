<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoomAmenitiesTableSeeder extends Seeder
{
    public function run()
    {
        DB::table('room_amenities')->insert([
            [
                'id' => 10,
                'language_id' => 7,
                'name' => 'Free Wifi',
                'serial_number' => 1,
                'created_at' => '2021-06-13 22:16:18',
                'updated_at' => '2021-06-13 22:16:18'
            ],
            [
                'id' => 11,
                'language_id' => 7,
                'name' => 'Parking',
                'serial_number' => 2,
                'created_at' => '2021-06-13 22:16:29',
                'updated_at' => '2021-06-13 22:16:29'
            ],
            [
                'id' => 12,
                'language_id' => 7,
                'name' => 'Family Rooms',
                'serial_number' => 3,
                'created_at' => '2021-06-13 22:16:44',
                'updated_at' => '2021-06-13 22:16:44'
            ],
            [
                'id' => 13,
                'language_id' => 7,
                'name' => 'Non Smoking Rooms',
                'serial_number' => 4,
                'created_at' => '2021-06-13 22:17:01',
                'updated_at' => '2021-06-13 22:17:01'
            ],
            [
                'id' => 14,
                'language_id' => 7,
                'name' => 'Gym / Fitness Centre',
                'serial_number' => 5,
                'created_at' => '2021-06-13 22:17:21',
                'updated_at' => '2021-06-13 22:17:21'
            ],
            [
                'id' => 15,
                'language_id' => 7,
                'name' => 'Pets Allowed',
                'serial_number' => 6,
                'created_at' => '2021-06-13 22:17:34',
                'updated_at' => '2021-06-13 22:17:34'
            ],
            [
                'id' => 16,
                'language_id' => 7,
                'name' => 'Tea/Coffee Maker in All Rooms',
                'serial_number' => 7,
                'created_at' => '2021-06-13 22:17:34',
                'updated_at' => '2021-06-13 22:17:34'
            ],
            [
                'id' => 17,
                'language_id' => 8,
                'name' => 'واى فاى مجانى',
                'serial_number' => 1,
                'created_at' => '2021-06-13 22:19:14',
                'updated_at' => '2021-06-13 22:19:14'
            ],
            [
                'id' => 18,
                'language_id' => 8,
                'name' => 'موقف سيارات',
                'serial_number' => 2,
                'created_at' => '2021-06-13 22:19:25',
                'updated_at' => '2021-06-13 22:19:25'
            ],
            [
                'id' => 19,
                'language_id' => 8,
                'name' => 'غرف عائلية',
                'serial_number' => 3,
                'created_at' => '2021-06-13 22:19:39',
                'updated_at' => '2021-06-13 22:19:39'
            ],
            [
                'id' => 20,
                'language_id' => 8,
                'name' => 'غرف ممنوع فيها التدخين',
                'serial_number' => 4,
                'created_at' => '2021-06-13 22:19:50',
                'updated_at' => '2021-06-13 22:19:50'
            ],
            [
                'id' => 21,
                'language_id' => 8,
                'name' => 'صالة رياضية / مركز لياقة بدنية',
                'serial_number' => 5,
                'created_at' => '2021-06-13 22:20:00',
                'updated_at' => '2021-06-13 22:20:00'
            ],
            [
                'id' => 22,
                'language_id' => 8,
                'name' => 'مسموح بدخول الحيوانات الأليفة',
                'serial_number' => 6,
                'created_at' => '2021-06-13 22:20:14',
                'updated_at' => '2021-06-13 22:20:14'
            ],
            [
                'id' => 23,
                'language_id' => 8,
                'name' => 'ماكينة صنع الشاي / القهوة في جميع الغرف',
                'serial_number' => 7,
                'created_at' => '2021-06-13 22:20:25',
                'updated_at' => '2021-06-13 22:20:25'
            ]
        ]);
    }
}