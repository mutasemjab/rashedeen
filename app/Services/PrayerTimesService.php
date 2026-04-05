<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

/**
 * Wrapper for Aladhan API (aladhan.com) — Free, no key required.
 * Docs: https://aladhan.com/prayer-times-api
 *
 * Calculation Methods:
 *  1  = University of Islamic Sciences, Karachi
 *  2  = Islamic Society of North America (ISNA)
 *  3  = Muslim World League
 *  4  = Umm Al-Qura, Makkah
 *  5  = Egyptian General Authority of Survey
 *  14 = Diyanet İşleri Başkanlığı, Turkey
 *  15 = Spiritual Administration of Muslims of Russia
 */
class PrayerTimesService
{
    private const BASE_URL = 'https://api.aladhan.com/v1';

    /**
     * Get prayer times by city & country for a specific date.
     */
    public function getByCity(
        string $city,
        string $country,
        int $method = 4,
        ?string $date = null
    ): array {
        $date = $date ?? now()->format('d-m-Y');
        $cacheKey = "prayer.city.{$city}.{$country}.{$method}.{$date}";

        return Cache::remember($cacheKey, 60 * 60 * 12, function () use ($city, $country, $method, $date) {
            $response = Http::get(self::BASE_URL . '/timingsByCity/' . $date, [
                'city'    => $city,
                'country' => $country,
                'method'  => $method,
            ]);
            return $response->json('data', []);
        });
    }

    /**
     * Get prayer times by coordinates (more accurate for mobile apps).
     */
    public function getByCoordinates(
        float $latitude,
        float $longitude,
        int $method = 4,
        ?string $date = null
    ): array {
        $date = $date ?? now()->format('d-m-Y');
        $cacheKey = "prayer.coords.{$latitude}.{$longitude}.{$method}.{$date}";

        return Cache::remember($cacheKey, 60 * 60 * 12, function () use ($latitude, $longitude, $method, $date) {
            $response = Http::get(self::BASE_URL . '/timings/' . $date, [
                'latitude'  => $latitude,
                'longitude' => $longitude,
                'method'    => $method,
            ]);
            return $response->json('data', []);
        });
    }

    /**
     * Get full month prayer calendar by city.
     */
    public function getMonthlyByCity(
        string $city,
        string $country,
        int $method = 4,
        ?int $month = null,
        ?int $year = null
    ): array {
        $month = $month ?? now()->month;
        $year  = $year  ?? now()->year;
        $cacheKey = "prayer.monthly.{$city}.{$country}.{$method}.{$year}.{$month}";

        return Cache::remember($cacheKey, 60 * 60 * 24, function () use ($city, $country, $method, $month, $year) {
            $response = Http::get(self::BASE_URL . '/calendarByCity', [
                'city'    => $city,
                'country' => $country,
                'method'  => $method,
                'month'   => $month,
                'year'    => $year,
            ]);
            return $response->json('data', []);
        });
    }

    /**
     * Get Hijri date for today or given Gregorian date.
     */
    public function getHijriDate(?string $date = null): array
    {
        $date = $date ?? now()->format('d-m-Y');
        $cacheKey = "hijri.date.{$date}";

        return Cache::remember($cacheKey, 60 * 60 * 24, function () use ($date) {
            $response = Http::get(self::BASE_URL . '/gToH/' . $date);
            return $response->json('data', []);
        });
    }

    /**
     * Get Islamic calendar for a month.
     */
    public function getIslamicCalendar(?int $month = null, ?int $year = null): array
    {
        $month = $month ?? now()->month;
        $year  = $year  ?? now()->year;
        $cacheKey = "islamic.calendar.{$year}.{$month}";

        return Cache::remember($cacheKey, 60 * 60 * 24, function () use ($month, $year) {
            $response = Http::get(self::BASE_URL . '/gToHCalendar/' . $month . '/' . $year);
            return $response->json('data', []);
        });
    }
}
