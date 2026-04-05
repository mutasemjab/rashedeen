<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

/**
 * Wrapper for Al-Quran Cloud API (alquran.cloud) — Free, no key required.
 * Docs: https://alquran.cloud/api
 */
class QuranApiService
{
    private const BASE_URL = 'https://api.alquran.cloud/v1';
    private const CACHE_TTL = 60 * 60 * 24 * 30; // 30 days — Quran data never changes

    public function getSurahList(): array
    {
        return Cache::remember('quran.surah_list', self::CACHE_TTL, function () {
            $response = Http::get(self::BASE_URL . '/surah');
            return $response->json('data', []);
        });
    }

    public function getSurah(int $surahNumber, string $edition = 'quran-uthmani'): array
    {
        $cacheKey = "quran.surah.{$surahNumber}.{$edition}";

        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($surahNumber, $edition) {
            $response = Http::get(self::BASE_URL . "/surah/{$surahNumber}/{$edition}");
            return $response->json('data', []);
        });
    }

    /**
     * Get surah with tafsir + Arabic text combined.
     * Returns editions: quran-uthmani + ar.muyassar (tafsir in Arabic)
     */
    public function getSurahWithTafsir(int $surahNumber): array
    {
        $cacheKey = "quran.surah_tafsir.{$surahNumber}";

        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($surahNumber) {
            $editions = 'quran-uthmani,ar.muyassar';
            $response = Http::get(self::BASE_URL . "/surah/{$surahNumber}/editions/{$editions}");
            return $response->json('data', []);
        });
    }

    /**
     * Get audio recitation for a surah.
     * $reciterIdentifier examples: ar.alafasy, ar.abdurrahmaansudais, ar.husary
     */
    public function getSurahAudio(int $surahNumber, string $reciterIdentifier = 'ar.alafasy'): array
    {
        $cacheKey = "quran.audio.{$surahNumber}.{$reciterIdentifier}";

        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($surahNumber, $reciterIdentifier) {
            $response = Http::get(self::BASE_URL . "/surah/{$surahNumber}/{$reciterIdentifier}");
            return $response->json('data', []);
        });
    }

    public function getEditions(string $type = 'audio', string $language = 'ar'): array
    {
        $cacheKey = "quran.editions.{$type}.{$language}";

        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($type, $language) {
            $response = Http::get(self::BASE_URL . '/edition', [
                'type'     => $type,
                'language' => $language,
            ]);
            return $response->json('data', []);
        });
    }

    public function searchInQuran(string $keyword, string $surah = 'all', string $language = 'ar'): array
    {
        // Search results are not cached due to dynamic nature
        $response = Http::get(self::BASE_URL . "/search/{$keyword}/{$surah}/{$language}");
        return $response->json('data', []);
    }
}
