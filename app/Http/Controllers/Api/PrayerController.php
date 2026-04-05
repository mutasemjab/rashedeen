<?php

namespace App\Http\Controllers\Api;

use App\Models\PrayerSetting;
use App\Services\PrayerTimesService;
use Illuminate\Http\Request;

class PrayerController extends BaseApiController
{
    public function __construct(private PrayerTimesService $prayer) {}

    /** GET /api/prayer/times?city=&country=&method=4&date= */
    public function byCity(Request $request)
    {
        $request->validate([
            'city'    => 'required|string',
            'country' => 'required|string',
            'method'  => 'nullable|integer|between:1,23',
        ]);

        $data = $this->prayer->getByCity(
            $request->city,
            $request->country,
            (int) $request->get('method', 4),
            $request->get('date')
        );

        return $this->success($data);
    }

    /** GET /api/prayer/times/coordinates?lat=&lng=&method=4&date= */
    public function byCoordinates(Request $request)
    {
        $request->validate([
            'lat'    => 'required|numeric|between:-90,90',
            'lng'    => 'required|numeric|between:-180,180',
            'method' => 'nullable|integer|between:1,23',
        ]);

        $data = $this->prayer->getByCoordinates(
            (float) $request->lat,
            (float) $request->lng,
            (int) $request->get('method', 4),
            $request->get('date')
        );

        return $this->success($data);
    }

    /** GET /api/prayer/calendar?city=&country=&method=&month=&year= */
    public function calendar(Request $request)
    {
        $request->validate([
            'city'    => 'required|string',
            'country' => 'required|string',
        ]);

        $data = $this->prayer->getMonthlyByCity(
            $request->city,
            $request->country,
            (int) $request->get('method', 4),
            $request->get('month') ? (int) $request->month : null,
            $request->get('year')  ? (int) $request->year  : null,
        );

        return $this->success($data);
    }

    /** GET /api/prayer/hijri?date=01-01-2025 */
    public function hijriDate(Request $request)
    {
        $data = $this->prayer->getHijriDate($request->get('date'));
        return $this->success($data);
    }

    /** GET /api/prayer/islamic-calendar?month=&year= */
    public function islamicCalendar(Request $request)
    {
        $data = $this->prayer->getIslamicCalendar(
            $request->get('month') ? (int) $request->month : null,
            $request->get('year')  ? (int) $request->year  : null,
        );
        return $this->success($data);
    }

    // ─── Prayer Settings (protected) ─────────────────────────────────

    /** GET /api/prayer/settings */
    public function getSettings(Request $request)
    {
        $settings = $request->user()->prayerSettings
            ?? $request->user()->prayerSettings()->create([]);

        return $this->success($settings);
    }

    /** PUT /api/prayer/settings */
    public function updateSettings(Request $request)
    {
        $request->validate([
            'city'                  => 'nullable|string|max:100',
            'country'               => 'nullable|string|max:100',
            'latitude'              => 'nullable|numeric',
            'longitude'             => 'nullable|numeric',
            'calculation_method'    => 'nullable|string|max:50',
            'notify_fajr'           => 'nullable|boolean',
            'notify_dhuhr'          => 'nullable|boolean',
            'notify_asr'            => 'nullable|boolean',
            'notify_maghrib'        => 'nullable|boolean',
            'notify_isha'           => 'nullable|boolean',
            'notify_morning_adhkar' => 'nullable|boolean',
            'notify_evening_adhkar' => 'nullable|boolean',
            'notify_before_minutes' => 'nullable|integer|between:0,60',
        ]);

        $settings = $request->user()->prayerSettings()->updateOrCreate(
            ['user_id' => $request->user()->id],
            $request->only([
                'city', 'country', 'latitude', 'longitude', 'calculation_method',
                'notify_fajr', 'notify_dhuhr', 'notify_asr', 'notify_maghrib', 'notify_isha',
                'notify_morning_adhkar', 'notify_evening_adhkar', 'notify_before_minutes',
            ])
        );

        return $this->success($settings, 'تم حفظ إعدادات الصلاة');
    }
}
