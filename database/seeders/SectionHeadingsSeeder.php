<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SectionHeadingsSeeder extends Seeder
{
    public function run()
    {
        DB::table('section_headings')->insert([
            [
                'id' => 4,
                'language_id' => 7,
                'room_section_title' => 'Featured Rooms',
                'room_section_subtitle' => 'Modern Hotel & Room For Luxury Living',
                'room_section_text' => 'Ullam corporis suscipit laboriosam nisi ut aliqucoe modi consequatur Quis autem vel eum iure repreh nderitqui in ea voluptate velit esse quam nihil molestiae',
                'service_section_title' => 'Our Services',
                'service_section_subtitle' => 'We Provide Most Exclusive Hotel & Room Services',
                'booking_section_title' => 'Looking For Luxury Hotel',
                'booking_section_subtitle' => 'Book Right Now',
                'booking_section_button' => 'Book Now',
                'booking_section_button_url' => 'http://example.com/',
                'booking_section_video_url' => 'https://www.youtube.com/watch?v=4eJ8sJGh5dA',
                'package_section_title' => 'Featured Tour Packages',
                'package_section_subtitle' => 'Take a Look at Our Awesome Packages',
                'facility_section_title' => 'Why Choose Us',
                'facility_section_subtitle' => 'We Care You & We Feel What’s Needs For Good Living',
                'facility_section_image' => '1623656923.jpg',
                'testimonial_section_title' => 'Clients Feedback',
                'testimonial_section_subtitle' => 'What Our Satisfied Clients Say About Us',
                'testimonial_section_image' => '1623664651.jpg',
                'faq_section_title' => 'Frequently Asked Questions',
                'faq_section_subtitle' => 'Since 1990 We Provides Professional Service',
                'faq_section_image' => '1623653751.jpg',
                'blog_section_title' => 'Latest Blogs',
                'blog_section_subtitle' => 'Take a Look at Our Awesome Blogs',
                'created_at' => '2021-06-13 09:20:26',
                'updated_at' => '2022-11-02 03:10:13',
            ],
            [
                'id' => 5,
                'language_id' => 8,
                'room_section_title' => 'غرف مميزة',
                'room_section_subtitle' => 'فندق وغرفة حديثة للعيش الفاخر',
                'room_section_text' => 'ولكن من سيتعهد في أي وقت مضى ، ولكن من أجل التخلص من أنماط عواقب أي من الجسد أو قانونه فيه ، متعة لا تحمل أي تبرير مزعج nderitqui',
                'service_section_title' => 'خدماتنا',
                'service_section_subtitle' => 'نحن نقدم خدمات الفنادق والغرف الأكثر تميزًا',
                'booking_section_title' => 'البحث عن فندق فاخر',
                'booking_section_subtitle' => 'احجز الآن',
                'booking_section_button' => 'احجز الآن',
                'booking_section_button_url' => 'http://example.com/',
                'booking_section_video_url' => 'https://www.youtube.com/watch?v=4eJ8sJGh5dA',
                'package_section_title' => 'حزم جولة مميزة',
                'package_section_subtitle' => 'ألق نظرة على حزمنا الرائعة',
                'facility_section_title' => 'لماذا أخترتنا',
                'facility_section_subtitle' => 'نحن نهتم بك ونشعر بما تحتاجه لحياة جيدة',
                'facility_section_image' => '1623657342.jpg',
                'testimonial_section_title' => 'ملاحظات العملاء',
                'testimonial_section_subtitle' => 'ماذا يقول عملاؤنا الراضون عنا',
                'testimonial_section_image' => '1623664996.jpg',
                'faq_section_title' => 'أسئلة مكررة',
                'faq_section_subtitle' => 'منذ 1990 نحن نقدم خدمة احترافية',
                'faq_section_image' => '1623654589.jpg',
                'blog_section_title' => null,
                'blog_section_subtitle' => null,
                'created_at' => '2021-06-14 01:09:49',
                'updated_at' => '2021-06-14 04:03:16',
            ]
        ]);
    }
}