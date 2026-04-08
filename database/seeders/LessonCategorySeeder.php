<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LessonCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name'       => 'Quran Sciences',
                'name_ar'    => 'علوم القرآن',
                'icon'       => 'book-open',
                'is_active'  => true,
                'sort_order' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'       => 'Hadith Sciences',
                'name_ar'    => 'علوم الحديث',
                'icon'       => 'scroll',
                'is_active'  => true,
                'sort_order' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'       => 'Islamic Jurisprudence',
                'name_ar'    => 'الفقه الإسلامي',
                'icon'       => 'scale',
                'is_active'  => true,
                'sort_order' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'       => 'Creed (Aqeedah)',
                'name_ar'    => 'العقيدة الإسلامية',
                'icon'       => 'shield',
                'is_active'  => true,
                'sort_order' => 4,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'       => 'Islamic History & Biography',
                'name_ar'    => 'التاريخ والسيرة النبوية',
                'icon'       => 'clock',
                'is_active'  => true,
                'sort_order' => 5,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('lesson_categories')->insert($categories);
    }
}
