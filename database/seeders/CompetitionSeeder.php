<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CompetitionSeeder extends Seeder
{
    public function run(): void
    {
        $competitions = [
            [
                'title'              => 'مسابقة تلاوة القرآن الكريم',
                'description'        => 'مسابقة في تلاوة القرآن الكريم وأحكام التجويد للمرحلة الأولى، تشمل أسئلة متنوعة حول السور وأحكام التلاوة.',
                'prize'              => 'جائزة مالية قدرها 500 دولار + شهادة تقدير',
                'prize_image'        => null,
                'starts_at'          => '2026-04-10 08:00:00',
                'ends_at'            => '2026-04-20 23:59:00',
                'time_limit_minutes' => 30,
                'status'             => 'active',
                'participants_count' => 0,
                'created_at'         => now(),
                'updated_at'         => now(),
            ],
            [
                'title'              => 'مسابقة الحديث النبوي الشريف',
                'description'        => 'مسابقة تختبر معرفة المشتركين بالأحاديث النبوية الشريفة ورواتها وأحكامها.',
                'prize'              => 'مجموعة كتب إسلامية قيمة + شهادة تقدير',
                'prize_image'        => null,
                'starts_at'          => '2026-05-01 08:00:00',
                'ends_at'            => '2026-05-15 23:59:00',
                'time_limit_minutes' => 25,
                'status'             => 'draft',
                'participants_count' => 0,
                'created_at'         => now(),
                'updated_at'         => now(),
            ],
            [
                'title'              => 'مسابقة السيرة النبوية',
                'description'        => 'اختبر معلوماتك في السيرة النبوية الشريفة وأحداثها الكبرى.',
                'prize'              => 'رحلة عمرة مدفوعة التكاليف',
                'prize_image'        => null,
                'starts_at'          => '2026-03-01 08:00:00',
                'ends_at'            => '2026-03-31 23:59:00',
                'time_limit_minutes' => 45,
                'status'             => 'ended',
                'participants_count' => 328,
                'created_at'         => now(),
                'updated_at'         => now(),
            ],
        ];

        DB::table('competitions')->insert($competitions);

        // أسئلة المسابقة الأولى (تلاوة القرآن)
        $questionsComp1 = [
            [
                'competition_id' => 1,
                'question'       => 'كم عدد سور القرآن الكريم؟',
                'surah_number'   => null,
                'ayah_number'    => null,
                'options'        => json_encode(['أ - 110', 'ب - 114', 'ج - 120', 'د - 100']),
                'correct_option' => 1,
                'points'         => 10,
                'sort_order'     => 1,
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
            [
                'competition_id' => 1,
                'question'       => 'ما هي أطول سورة في القرآن الكريم؟',
                'surah_number'   => 2,
                'ayah_number'    => null,
                'options'        => json_encode(['أ - سورة آل عمران', 'ب - سورة البقرة', 'ج - سورة النساء', 'د - سورة المائدة']),
                'correct_option' => 1,
                'points'         => 10,
                'sort_order'     => 2,
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
            [
                'competition_id' => 1,
                'question'       => 'ما هي أقصر سورة في القرآن الكريم؟',
                'surah_number'   => 108,
                'ayah_number'    => null,
                'options'        => json_encode(['أ - سورة الفلق', 'ب - سورة الناس', 'ج - سورة الكوثر', 'د - سورة الإخلاص']),
                'correct_option' => 2,
                'points'         => 10,
                'sort_order'     => 3,
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
            [
                'competition_id' => 1,
                'question'       => 'ما هو حكم النون الساكنة إذا جاء بعدها حرف من حروف الحلق؟',
                'surah_number'   => null,
                'ayah_number'    => null,
                'options'        => json_encode(['أ - الإدغام', 'ب - الإخفاء', 'ج - الإظهار', 'د - القلب']),
                'correct_option' => 2,
                'points'         => 15,
                'sort_order'     => 4,
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
            [
                'competition_id' => 1,
                'question'       => 'في أي سورة وردت آية الكرسي؟',
                'surah_number'   => 2,
                'ayah_number'    => 255,
                'options'        => json_encode(['أ - سورة آل عمران', 'ب - سورة البقرة', 'ج - سورة النساء', 'د - سورة الأنعام']),
                'correct_option' => 1,
                'points'         => 10,
                'sort_order'     => 5,
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
        ];

        // أسئلة المسابقة الثالثة (السيرة النبوية)
        $questionsComp3 = [
            [
                'competition_id' => 3,
                'question'       => 'في أي عام وُلد النبي محمد ﷺ؟',
                'surah_number'   => null,
                'ayah_number'    => null,
                'options'        => json_encode(['أ - 570 م', 'ب - 580 م', 'ج - 560 م', 'د - 571 م']),
                'correct_option' => 0,
                'points'         => 10,
                'sort_order'     => 1,
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
            [
                'competition_id' => 3,
                'question'       => 'في أي غزوة انتصر المسلمون في أول مواجهة كبرى مع قريش؟',
                'surah_number'   => null,
                'ayah_number'    => null,
                'options'        => json_encode(['أ - غزوة أحد', 'ب - غزوة بدر', 'ج - غزوة الخندق', 'د - غزوة تبوك']),
                'correct_option' => 1,
                'points'         => 10,
                'sort_order'     => 2,
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
            [
                'competition_id' => 3,
                'question'       => 'كم كانت مدة الهجرة النبوية إلى المدينة المنورة؟',
                'surah_number'   => null,
                'ayah_number'    => null,
                'options'        => json_encode(['أ - 5 أيام', 'ب - 14 يوماً', 'ج - 10 أيام', 'د - 12 يوماً']),
                'correct_option' => 2,
                'points'         => 15,
                'sort_order'     => 3,
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
        ];

        DB::table('competition_questions')->insert($questionsComp1);
        DB::table('competition_questions')->insert($questionsComp3);
    }
}
