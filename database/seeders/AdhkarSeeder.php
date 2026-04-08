<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AdhkarSeeder extends Seeder
{
    public function run(): void
    {
        // category_id 1 = أذكار الصباح
        // category_id 2 = أذكار المساء
        // category_id 3 = أذكار النوم
        // category_id 4 = أذكار بعد الصلاة
        // category_id 5 = أذكار عامة

        $adhkar = [
            // أذكار الصباح
            [
                'category_id'     => 1,
                'text'            => 'أَصْبَحْنَا وَأَصْبَحَ الْمُلْكُ لِلَّهِ، وَالْحَمْدُ لِلَّهِ، لَا إِلَهَ إِلَّا اللَّهُ وَحْدَهُ لَا شَرِيكَ لَهُ، لَهُ الْمُلْكُ وَلَهُ الْحَمْدُ وَهُوَ عَلَى كُلِّ شَيْءٍ قَدِيرٌ.',
                'transliteration' => 'Asbahna wa asbahal mulku lillah, walhamdu lillah, la ilaha illallahu wahdahu la sharika lah, lahul mulku walahul hamd, wa huwa ala kulli shay\'in qadir.',
                'translation'     => 'We have reached the morning and at this very time unto Allah belongs all sovereignty, and all praise is for Allah. None has the right to be worshipped except Allah, alone, without partner, to Him belongs all sovereignty and praise and He is over all things omnipotent.',
                'virtue'          => 'من قالها حين يصبح أُعطي خير ذلك اليوم.',
                'source'          => 'أبو داود',
                'repeat_count'    => 1,
                'audio_url'       => null,
                'sort_order'      => 1,
                'created_at'      => now(),
                'updated_at'      => now(),
            ],
            [
                'category_id'     => 1,
                'text'            => 'اللَّهُمَّ بِكَ أَصْبَحْنَا، وَبِكَ أَمْسَيْنَا، وَبِكَ نَحْيَا، وَبِكَ نَمُوتُ وَإِلَيْكَ النُّشُورُ.',
                'transliteration' => 'Allahumma bika asbahna, wa bika amsayna, wa bika nahya, wa bika namutu wa ilaikan nushur.',
                'translation'     => 'O Allah, by Your leave we have reached the morning and by Your leave we have reached the evening, by Your leave we live and die and unto You is our resurrection.',
                'virtue'          => null,
                'source'          => 'الترمذي',
                'repeat_count'    => 1,
                'audio_url'       => null,
                'sort_order'      => 2,
                'created_at'      => now(),
                'updated_at'      => now(),
            ],
            [
                'category_id'     => 1,
                'text'            => 'سُبْحَانَ اللَّهِ وَبِحَمْدِهِ.',
                'transliteration' => 'Subhanallahi wa bihamdih.',
                'translation'     => 'Glory is to Allah and praise is to Him.',
                'virtue'          => 'من قالها مئة مرة في اليوم حُطَّت خطاياه وإن كانت مثل زبد البحر.',
                'source'          => 'البخاري ومسلم',
                'repeat_count'    => 100,
                'audio_url'       => null,
                'sort_order'      => 3,
                'created_at'      => now(),
                'updated_at'      => now(),
            ],

            // أذكار المساء
            [
                'category_id'     => 2,
                'text'            => 'أَمْسَيْنَا وَأَمْسَى الْمُلْكُ لِلَّهِ، وَالْحَمْدُ لِلَّهِ، لَا إِلَهَ إِلَّا اللَّهُ وَحْدَهُ لَا شَرِيكَ لَهُ، لَهُ الْمُلْكُ وَلَهُ الْحَمْدُ وَهُوَ عَلَى كُلِّ شَيْءٍ قَدِيرٌ.',
                'transliteration' => 'Amsayna wa amsal mulku lillah, walhamdu lillah, la ilaha illallahu wahdahu la sharika lah, lahul mulku walahul hamd, wa huwa ala kulli shay\'in qadir.',
                'translation'     => 'We have reached the evening and at this very time unto Allah belongs all sovereignty, and all praise is for Allah. None has the right to be worshipped except Allah, alone, without partner, to Him belongs all sovereignty and praise and He is over all things omnipotent.',
                'virtue'          => 'من قالها حين يمسي أُعطي خير تلك الليلة.',
                'source'          => 'أبو داود',
                'repeat_count'    => 1,
                'audio_url'       => null,
                'sort_order'      => 1,
                'created_at'      => now(),
                'updated_at'      => now(),
            ],
            [
                'category_id'     => 2,
                'text'            => 'اللَّهُمَّ بِكَ أَمْسَيْنَا، وَبِكَ أَصْبَحْنَا، وَبِكَ نَحْيَا، وَبِكَ نَمُوتُ وَإِلَيْكَ الْمَصِيرُ.',
                'transliteration' => 'Allahumma bika amsayna, wa bika asbahna, wa bika nahya, wa bika namutu wa ilaykal masir.',
                'translation'     => 'O Allah, by Your leave we have reached the evening and by Your leave we have reached the morning, by Your leave we live and die and unto You is our return.',
                'virtue'          => null,
                'source'          => 'الترمذي',
                'repeat_count'    => 1,
                'audio_url'       => null,
                'sort_order'      => 2,
                'created_at'      => now(),
                'updated_at'      => now(),
            ],

            // أذكار النوم
            [
                'category_id'     => 3,
                'text'            => 'بِاسْمِكَ اللَّهُمَّ أَمُوتُ وَأَحْيَا.',
                'transliteration' => 'Bismika Allahumma amutu wa ahya.',
                'translation'     => 'In Your name O Allah, I die and I live.',
                'virtue'          => null,
                'source'          => 'البخاري',
                'repeat_count'    => 1,
                'audio_url'       => null,
                'sort_order'      => 1,
                'created_at'      => now(),
                'updated_at'      => now(),
            ],
            [
                'category_id'     => 3,
                'text'            => 'اللَّهُمَّ قِنِي عَذَابَكَ يَوْمَ تَبْعَثُ عِبَادَكَ.',
                'transliteration' => 'Allahumma qini adhabaka yawma tab\'athu ibadak.',
                'translation'     => 'O Allah, protect me from Your punishment on the day You resurrect Your servants.',
                'virtue'          => null,
                'source'          => 'أبو داود والترمذي',
                'repeat_count'    => 3,
                'audio_url'       => null,
                'sort_order'      => 2,
                'created_at'      => now(),
                'updated_at'      => now(),
            ],

            // أذكار بعد الصلاة
            [
                'category_id'     => 4,
                'text'            => 'أَسْتَغْفِرُ اللَّهَ.',
                'transliteration' => 'Astaghfirullah.',
                'translation'     => 'I seek forgiveness from Allah.',
                'virtue'          => 'يُقال ثلاثاً بعد كل صلاة.',
                'source'          => 'مسلم',
                'repeat_count'    => 3,
                'audio_url'       => null,
                'sort_order'      => 1,
                'created_at'      => now(),
                'updated_at'      => now(),
            ],
            [
                'category_id'     => 4,
                'text'            => 'اللَّهُمَّ أَنْتَ السَّلَامُ وَمِنْكَ السَّلَامُ، تَبَارَكْتَ ذَا الْجَلَالِ وَالْإِكْرَامِ.',
                'transliteration' => 'Allahumma antas-salam wa minkas-salam, tabarakta dhal-jalali wal-ikram.',
                'translation'     => 'O Allah, You are Peace and from You comes peace. Blessed are You, O Owner of majesty and honor.',
                'virtue'          => null,
                'source'          => 'مسلم',
                'repeat_count'    => 1,
                'audio_url'       => null,
                'sort_order'      => 2,
                'created_at'      => now(),
                'updated_at'      => now(),
            ],
            [
                'category_id'     => 4,
                'text'            => 'سُبْحَانَ اللَّهِ.',
                'transliteration' => 'Subhanallah.',
                'translation'     => 'Glory is to Allah.',
                'virtue'          => 'يُقال ثلاثاً وثلاثين مرة بعد كل صلاة.',
                'source'          => 'مسلم',
                'repeat_count'    => 33,
                'audio_url'       => null,
                'sort_order'      => 3,
                'created_at'      => now(),
                'updated_at'      => now(),
            ],
            [
                'category_id'     => 4,
                'text'            => 'الْحَمْدُ لِلَّهِ.',
                'transliteration' => 'Alhamdu lillah.',
                'translation'     => 'All praise is for Allah.',
                'virtue'          => 'يُقال ثلاثاً وثلاثين مرة بعد كل صلاة.',
                'source'          => 'مسلم',
                'repeat_count'    => 33,
                'audio_url'       => null,
                'sort_order'      => 4,
                'created_at'      => now(),
                'updated_at'      => now(),
            ],
            [
                'category_id'     => 4,
                'text'            => 'اللَّهُ أَكْبَرُ.',
                'transliteration' => 'Allahu akbar.',
                'translation'     => 'Allah is the greatest.',
                'virtue'          => 'يُقال ثلاثاً وثلاثين مرة بعد كل صلاة وتُختم بلا إله إلا الله وحده لا شريك له.',
                'source'          => 'مسلم',
                'repeat_count'    => 33,
                'audio_url'       => null,
                'sort_order'      => 5,
                'created_at'      => now(),
                'updated_at'      => now(),
            ],

            // أذكار عامة
            [
                'category_id'     => 5,
                'text'            => 'لَا إِلَهَ إِلَّا اللَّهُ وَحْدَهُ لَا شَرِيكَ لَهُ، لَهُ الْمُلْكُ وَلَهُ الْحَمْدُ وَهُوَ عَلَى كُلِّ شَيْءٍ قَدِيرٌ.',
                'transliteration' => 'La ilaha illallahu wahdahu la sharika lah, lahul mulku walahul hamd, wa huwa ala kulli shay\'in qadir.',
                'translation'     => 'None has the right to be worshipped except Allah, alone, without partner, to Him belongs all sovereignty and praise and He is over all things omnipotent.',
                'virtue'          => 'من قالها مئة مرة في يومه كانت له عدل عشر رقاب وكُتبت له مئة حسنة.',
                'source'          => 'البخاري ومسلم',
                'repeat_count'    => 100,
                'audio_url'       => null,
                'sort_order'      => 1,
                'created_at'      => now(),
                'updated_at'      => now(),
            ],
            [
                'category_id'     => 5,
                'text'            => 'سُبْحَانَ اللَّهِ وَبِحَمْدِهِ، سُبْحَانَ اللَّهِ الْعَظِيمِ.',
                'transliteration' => 'Subhanallahi wa bihamdih, subhanallahil azim.',
                'translation'     => 'Glory is to Allah and praise is to Him, Glory is to Allah the Magnificent.',
                'virtue'          => 'كلمتان خفيفتان على اللسان، ثقيلتان في الميزان، حبيبتان إلى الرحمن.',
                'source'          => 'البخاري ومسلم',
                'repeat_count'    => 1,
                'audio_url'       => null,
                'sort_order'      => 2,
                'created_at'      => now(),
                'updated_at'      => now(),
            ],
        ];

        DB::table('adhkars')->insert($adhkar);
    }
}
