<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SermonSeeder extends Seeder
{
    public function run(): void
    {
        $sermons = [
            [
                'sheikh_id'        => 1,
                'title'            => 'خطبة الجمعة - التوبة والاستغفار',
                'description'      => 'خطبة جمعة مباركة تتناول أهمية التوبة والاستغفار وأثرها في حياة المسلم.',
                'video_url'        => 'https://www.youtube.com/watch?v=example1',
                'thumbnail'        => null,
                'sermon_date'      => '2026-03-07',
                'views'            => 1520,
                'duration_seconds' => 1800,
                'is_published'     => true,
                'created_at'       => now(),
                'updated_at'       => now(),
            ],
            [
                'sheikh_id'        => 2,
                'title'            => 'خطبة الجمعة - فضل شهر رمضان',
                'description'      => 'بيان فضائل شهر رمضان المبارك وكيفية الاستعداد والاستفادة منه.',
                'video_url'        => 'https://www.youtube.com/watch?v=example2',
                'thumbnail'        => null,
                'sermon_date'      => '2026-03-14',
                'views'            => 3200,
                'duration_seconds' => 2100,
                'is_published'     => true,
                'created_at'       => now(),
                'updated_at'       => now(),
            ],
            [
                'sheikh_id'        => 3,
                'title'            => 'خطبة الجمعة - صلة الأرحام',
                'description'      => 'خطبة عن أهمية صلة الأرحام وما رتَّب الإسلام على قطيعتها من عقوبات.',
                'video_url'        => 'https://www.youtube.com/watch?v=example3',
                'thumbnail'        => null,
                'sermon_date'      => '2026-03-21',
                'views'            => 2750,
                'duration_seconds' => 1950,
                'is_published'     => true,
                'created_at'       => now(),
                'updated_at'       => now(),
            ],
            [
                'sheikh_id'        => 4,
                'title'            => 'خطبة الجمعة - الأمانة في الإسلام',
                'description'      => 'حديث عن مكانة الأمانة في الإسلام وكيف يمكن للمسلم أن يكون أميناً في جميع جوانب حياته.',
                'video_url'        => 'https://www.youtube.com/watch?v=example4',
                'thumbnail'        => null,
                'sermon_date'      => '2026-03-28',
                'views'            => 1890,
                'duration_seconds' => 1680,
                'is_published'     => true,
                'created_at'       => now(),
                'updated_at'       => now(),
            ],
            [
                'sheikh_id'        => 5,
                'title'            => 'خطبة الجمعة - حقوق الجار',
                'description'      => 'بيان حقوق الجار في الإسلام والتأكيد على ضرورة حسن معاملة الجيران.',
                'video_url'        => 'https://www.youtube.com/watch?v=example5',
                'thumbnail'        => null,
                'sermon_date'      => '2026-04-04',
                'views'            => 980,
                'duration_seconds' => 1560,
                'is_published'     => true,
                'created_at'       => now(),
                'updated_at'       => now(),
            ],
        ];

        DB::table('sermons')->insert($sermons);
    }
}
