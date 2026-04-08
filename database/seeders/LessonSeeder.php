<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LessonSeeder extends Seeder
{
    public function run(): void
    {
        $lessons = [
            // علوم القرآن - الشيخ مشاري العفاسي
            [
                'sheikh_id'        => 1,
                'category_id'      => 1,
                'title'            => 'أحكام التجويد - الدرس الأول: النون الساكنة والتنوين',
                'description'      => 'شرح مفصل لأحكام النون الساكنة والتنوين مع التطبيق العملي.',
                'video_url'        => 'https://www.youtube.com/watch?v=lesson1',
                'thumbnail'        => null,
                'episode_number'   => 1,
                'series_name'      => 'أحكام التجويد',
                'duration_seconds' => 2700,
                'views'            => 4500,
                'is_published'     => true,
                'created_at'       => now(),
                'updated_at'       => now(),
            ],
            [
                'sheikh_id'        => 1,
                'category_id'      => 1,
                'title'            => 'أحكام التجويد - الدرس الثاني: الميم الساكنة',
                'description'      => 'شرح أحكام الميم الساكنة: الإدغام والإخفاء والإظهار.',
                'video_url'        => 'https://www.youtube.com/watch?v=lesson2',
                'thumbnail'        => null,
                'episode_number'   => 2,
                'series_name'      => 'أحكام التجويد',
                'duration_seconds' => 2400,
                'views'            => 3800,
                'is_published'     => true,
                'created_at'       => now(),
                'updated_at'       => now(),
            ],

            // علوم الحديث - الشيخ ماهر المعيقلي
            [
                'sheikh_id'        => 2,
                'category_id'      => 2,
                'title'            => 'مصطلح الحديث - الدرس الأول: مقدمة في علوم الحديث',
                'description'      => 'مقدمة شاملة في علم مصطلح الحديث وأهميته في الشريعة الإسلامية.',
                'video_url'        => 'https://www.youtube.com/watch?v=lesson3',
                'thumbnail'        => null,
                'episode_number'   => 1,
                'series_name'      => 'مصطلح الحديث',
                'duration_seconds' => 3000,
                'views'            => 2900,
                'is_published'     => true,
                'created_at'       => now(),
                'updated_at'       => now(),
            ],

            // الفقه الإسلامي - الشيخ عبد الرحمن السديس
            [
                'sheikh_id'        => 3,
                'category_id'      => 3,
                'title'            => 'فقه الطهارة - الدرس الأول: أحكام الوضوء',
                'description'      => 'بيان أحكام الوضوء وشروطه وفرائضه وسننه ومستحباته ونواقضه.',
                'video_url'        => 'https://www.youtube.com/watch?v=lesson4',
                'thumbnail'        => null,
                'episode_number'   => 1,
                'series_name'      => 'فقه الطهارة',
                'duration_seconds' => 3600,
                'views'            => 5100,
                'is_published'     => true,
                'created_at'       => now(),
                'updated_at'       => now(),
            ],
            [
                'sheikh_id'        => 3,
                'category_id'      => 3,
                'title'            => 'فقه الطهارة - الدرس الثاني: أحكام الغسل',
                'description'      => 'شرح موجبات الغسل وكيفيته وأحكامه الفقهية.',
                'video_url'        => 'https://www.youtube.com/watch?v=lesson5',
                'thumbnail'        => null,
                'episode_number'   => 2,
                'series_name'      => 'فقه الطهارة',
                'duration_seconds' => 3300,
                'views'            => 4200,
                'is_published'     => true,
                'created_at'       => now(),
                'updated_at'       => now(),
            ],

            // العقيدة - الشيخ محمد جبريل
            [
                'sheikh_id'        => 4,
                'category_id'      => 4,
                'title'            => 'أركان الإيمان - الدرس الأول: الإيمان بالله',
                'description'      => 'شرح مفصل للإيمان بالله وتوحيده في الربوبية والألوهية والأسماء والصفات.',
                'video_url'        => 'https://www.youtube.com/watch?v=lesson6',
                'thumbnail'        => null,
                'episode_number'   => 1,
                'series_name'      => 'أركان الإيمان',
                'duration_seconds' => 4200,
                'views'            => 6300,
                'is_published'     => true,
                'created_at'       => now(),
                'updated_at'       => now(),
            ],

            // السيرة النبوية - الشيخ سعود الشريم
            [
                'sheikh_id'        => 5,
                'category_id'      => 5,
                'title'            => 'السيرة النبوية - الدرس الأول: مولد النبي ﷺ ونشأته',
                'description'      => 'حديث عن مولد النبي محمد ﷺ ونشأته في مكة المكرمة وبداية حياته الكريمة.',
                'video_url'        => 'https://www.youtube.com/watch?v=lesson7',
                'thumbnail'        => null,
                'episode_number'   => 1,
                'series_name'      => 'السيرة النبوية',
                'duration_seconds' => 3900,
                'views'            => 7800,
                'is_published'     => true,
                'created_at'       => now(),
                'updated_at'       => now(),
            ],
            [
                'sheikh_id'        => 5,
                'category_id'      => 5,
                'title'            => 'السيرة النبوية - الدرس الثاني: بدء الوحي',
                'description'      => 'قصة نزول الوحي على النبي ﷺ وبدء الرسالة الإسلامية.',
                'video_url'        => 'https://www.youtube.com/watch?v=lesson8',
                'thumbnail'        => null,
                'episode_number'   => 2,
                'series_name'      => 'السيرة النبوية',
                'duration_seconds' => 4500,
                'views'            => 6900,
                'is_published'     => true,
                'created_at'       => now(),
                'updated_at'       => now(),
            ],
        ];

        DB::table('lessons')->insert($lessons);
    }
}
