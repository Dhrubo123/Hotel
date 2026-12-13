<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TestimonialsSeeder extends Seeder
{
    public function run()
    {
        DB::table('testimonials')->insert([
            [
                'id' => 24,
                'language_id' => 7,
                'client_image' => '1623664784.jpg',
                'client_name' => 'James M. Varney',
                'client_designation' => 'Managing Director, Summly',
                'comment' => 'Omnis voluptas assumde est omnis dolor reporibus autem quidam et aut ciise debitiset arerum neces tibus saep on ways feels like ways.',
                'serial_number' => 1,
                'created_at' => '2021-06-14 02:00:35',
                'updated_at' => '2021-06-14 03:59:44',
            ],
            [
                'id' => 25,
                'language_id' => 7,
                'client_image' => '1623664805.jpg',
                'client_name' => 'David K. Vinson',
                'client_designation' => 'CEO, Madchef',
                'comment' => 'At vero eos et accusamu way set iusto odio dignis ducimus qui bpraes enum voluptatum deleniti atque corrupti quos dolores others worlds.',
                'serial_number' => 2,
                'created_at' => '2021-06-14 02:01:16',
                'updated_at' => '2021-06-14 04:00:05',
            ],
            [
                'id' => 26,
                'language_id' => 7,
                'client_image' => '1623664825.jpg',
                'client_name' => 'James M. Varney',
                'client_designation' => 'Researcher, MIT',
                'comment' => 'Omnis voluptas assumde est omnis dolor reporibus autem quidam et aut ciise debitiset arerum neces tibus saep on ways feels like ways.',
                'serial_number' => 3,
                'created_at' => '2021-06-14 02:01:44',
                'updated_at' => '2021-06-14 04:00:25',
            ],
            [
                'id' => 27,
                'language_id' => 8,
                'client_image' => '1623665064.jpg',
                'client_name' => 'جيمس م. فارني',
                'client_designation' => 'العضو المنتدب ، Summly',
                'comment' => 'يفترض Omnis voluptas أن هناك مجموعة شاملة من الأدوات والآليات المتعلقة بالطرق التي تبدو وكأنها طرق.',
                'serial_number' => 1,
                'created_at' => '2021-06-14 02:02:54',
                'updated_at' => '2021-06-14 04:04:24',
            ],
            [
                'id' => 28,
                'language_id' => 8,
                'client_image' => '1623665091.jpg',
                'client_name' => 'جيمس م. فارني',
                'client_designation' => 'الرئيس التنفيذي ، Madchef',
                'comment' => 'يفترض Omnis voluptas أن هناك مجموعة شاملة من الأدوات والآليات المتعلقة بالطرق التي تبدو وكأنها طرق.',
                'serial_number' => 1,
                'created_at' => '2021-06-14 02:02:54',
                'updated_at' => '2021-06-14 04:04:51',
            ],
            [
                'id' => 29,
                'language_id' => 8,
                'client_image' => '1623665134.jpg',
                'client_name' => 'جيمس م. فارني',
                'client_designation' => 'باحث ، معهد ماساتشوستس للتكنولوجيا',
                'comment' => 'يفترض Omnis voluptas أن هناك مجموعة شاملة من الأدوات والآليات المتعلقة بالطرق التي تبدو وكأنها طرق.',
                'serial_number' => 1,
                'created_at' => '2021-06-14 02:02:54',
                'updated_at' => '2021-06-14 04:05:34',
            ],
        ]);
    }
}