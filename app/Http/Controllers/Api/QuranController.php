<?php

namespace App\Http\Controllers\Api;

use App\Services\QuranApiService;
use Illuminate\Http\Request;

class QuranController extends BaseApiController
{
    public function __construct(private QuranApiService $quran) {}

    /** GET /api/quran/surahs — قائمة السور */
    public function surahs()
    {
        $data = $this->quran->getSurahList();
        return $this->success($data);
    }

    /** GET /api/quran/surahs/{number} — نص السورة */
    public function surah(int $number)
    {
        if ($number < 1 || $number > 114) {
            return $this->error('رقم السورة غير صحيح', 422);
        }
        $data = $this->quran->getSurah($number);
        return $this->success($data);
    }

    /** GET /api/quran/surahs/{number}/tafsir — السورة مع التفسير */
    public function surahTafsir(int $number)
    {
        if ($number < 1 || $number > 114) {
            return $this->error('رقم السورة غير صحيح', 422);
        }
        $data = $this->quran->getSurahWithTafsir($number);
        return $this->success($data);
    }

    /** GET /api/quran/surahs/{number}/audio?reciter=ar.alafasy — صوت السورة */
    public function surahAudio(Request $request, int $number)
    {
        if ($number < 1 || $number > 114) {
            return $this->error('رقم السورة غير صحيح', 422);
        }
        $reciter = $request->get('reciter', 'ar.alafasy');
        $data    = $this->quran->getSurahAudio($number, $reciter);
        return $this->success($data);
    }

    /** GET /api/quran/reciters — قائمة القراء */
    public function reciters()
    {
        $data = $this->quran->getEditions('audio', 'ar');
        return $this->success($data);
    }

    /** GET /api/quran/search?q=keyword&surah=all — بحث في القرآن */
    public function search(Request $request)
    {
        $request->validate(['q' => 'required|string|min:2']);
        $data = $this->quran->searchInQuran(
            $request->q,
            $request->get('surah', 'all'),
            $request->get('language', 'ar')
        );
        return $this->success($data);
    }
}
