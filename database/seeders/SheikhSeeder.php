<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SheikhSeeder extends Seeder
{
    public function run(): void
    {
        $sheikhs = [
            [
                'name'       => 'Sheikh Mishary Rashid Alafasy',
                'name_ar'    => 'مشاري راشد العفاسي',
                'bio'        => 'قارئ ومنشد إسلامي كويتي، من أبرز قراء القرآن الكريم في العالم.',
                'image'      => null,
                'country'    => 'الكويت',
                'is_active'  => true,
                'sort_order' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'       => 'Sheikh Maher Al-Muaiqly',
                'name_ar'    => 'ماهر المعيقلي',
                'bio'        => 'إمام وخطيب المسجد الحرام بمكة المكرمة، قارئ متميز للقرآن الكريم.',
                'image'      => null,
                'country'    => 'المملكة العربية السعودية',
                'is_active'  => true,
                'sort_order' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'       => 'Sheikh Abdulrahman Al-Sudais',
                'name_ar'    => 'عبد الرحمن السديس',
                'bio'        => 'رئيس شؤون المسجد الحرام والمسجد النبوي، إمام وخطيب المسجد الحرام.',
                'image'      => null,
                'country'    => 'المملكة العربية السعودية',
                'is_active'  => true,
                'sort_order' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'       => 'Sheikh Mohamed Jibril',
                'name_ar'    => 'محمد جبريل',
                'bio'        => 'قارئ مصري متميز وإمام مسجد عمرو بن العاص بالقاهرة.',
                'image'      => null,
                'country'    => 'مصر',
                'is_active'  => true,
                'sort_order' => 4,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'       => 'Sheikh Saud Al-Shuraim',
                'name_ar'    => 'سعود الشريم',
                'bio'        => 'إمام وخطيب المسجد الحرام، من أبرز علماء المملكة العربية السعودية.',
                'image'      => null,
                'country'    => 'المملكة العربية السعودية',
                'is_active'  => true,
                'sort_order' => 5,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('sheikhs')->insert($sheikhs);
    }
}
