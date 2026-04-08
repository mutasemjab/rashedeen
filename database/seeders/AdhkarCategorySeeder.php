<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AdhkarCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name'       => 'Morning Adhkar',
                'name_ar'    => 'أذكار الصباح',
                'icon'       => 'sun',
                'color'      => '#F59E0B',
                'is_active'  => true,
                'sort_order' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'       => 'Evening Adhkar',
                'name_ar'    => 'أذكار المساء',
                'icon'       => 'moon',
                'color'      => '#6366F1',
                'is_active'  => true,
                'sort_order' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'       => 'Sleep Adhkar',
                'name_ar'    => 'أذكار النوم',
                'icon'       => 'bed',
                'color'      => '#8B5CF6',
                'is_active'  => true,
                'sort_order' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'       => 'After Prayer Adhkar',
                'name_ar'    => 'أذكار بعد الصلاة',
                'icon'       => 'prayer',
                'color'      => '#10B981',
                'is_active'  => true,
                'sort_order' => 4,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'       => 'General Adhkar',
                'name_ar'    => 'أذكار عامة',
                'icon'       => 'heart',
                'color'      => '#EF4444',
                'is_active'  => true,
                'sort_order' => 5,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('adhkar_categories')->insert($categories);
    }
}
