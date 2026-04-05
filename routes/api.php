<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\QuranController;
use App\Http\Controllers\Api\PrayerController;
use App\Http\Controllers\Api\AdhkarController;
use App\Http\Controllers\Api\SheikhController;
use App\Http\Controllers\Api\SermonController;
use App\Http\Controllers\Api\LessonController;
use App\Http\Controllers\Api\CommunityController;
use App\Http\Controllers\Api\CompetitionController;
use App\Http\Controllers\Api\BookmarkController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes — تطبيق الراشدين
|--------------------------------------------------------------------------
*/

// ══════════════════════════════════════════════════════════════════════
//  Auth — عام
// ══════════════════════════════════════════════════════════════════════
Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login',    [AuthController::class, 'login']);
});

// ══════════════════════════════════════════════════════════════════════
//  Public Routes — لا تحتاج تسجيل دخول
// ══════════════════════════════════════════════════════════════════════

// ── القرآن الكريم ─────────────────────────────────────────────────────
Route::prefix('quran')->group(function () {
    Route::get('surahs',                    [QuranController::class, 'surahs']);
    Route::get('surahs/{number}',           [QuranController::class, 'surah']);
    Route::get('surahs/{number}/tafsir',    [QuranController::class, 'surahTafsir']);
    Route::get('surahs/{number}/audio',     [QuranController::class, 'surahAudio']);
    Route::get('reciters',                  [QuranController::class, 'reciters']);
    Route::get('search',                    [QuranController::class, 'search']);
});

// ── مواقيت الصلاة ─────────────────────────────────────────────────────
Route::prefix('prayer')->group(function () {
    Route::get('times',             [PrayerController::class, 'byCity']);
    Route::get('times/coordinates', [PrayerController::class, 'byCoordinates']);
    Route::get('calendar',          [PrayerController::class, 'calendar']);
    Route::get('hijri',             [PrayerController::class, 'hijriDate']);
    Route::get('islamic-calendar',  [PrayerController::class, 'islamicCalendar']);
});

// ── الأذكار ───────────────────────────────────────────────────────────
Route::prefix('adhkar')->group(function () {
    Route::get('categories',       [AdhkarController::class, 'categories']);
    Route::get('categories/{id}',  [AdhkarController::class, 'byCategory']);
});

// ── الشيوخ ────────────────────────────────────────────────────────────
Route::prefix('sheikhs')->group(function () {
    Route::get('/',        [SheikhController::class, 'index']);
    Route::get('{sheikh}', [SheikhController::class, 'show']);
});

// ── خطب الجمعة ────────────────────────────────────────────────────────
Route::prefix('sermons')->group(function () {
    Route::get('/',         [SermonController::class, 'index']);
    Route::get('{sermon}',  [SermonController::class, 'show']);
});

// ── الدروس ────────────────────────────────────────────────────────────
Route::get('lesson-categories',    [LessonController::class, 'categories']);
Route::prefix('lessons')->group(function () {
    Route::get('/',         [LessonController::class, 'index']);
    Route::get('{lesson}',  [LessonController::class, 'show']);
});

// ── المجتمع — عرض فقط ─────────────────────────────────────────────────
Route::prefix('questions')->group(function () {
    Route::get('/',            [CommunityController::class, 'questions']);
    Route::get('{question}',   [CommunityController::class, 'showQuestion']);
});
Route::get('comments',         [CommunityController::class, 'comments']);
Route::get('comments/{comment}/replies', [CommunityController::class, 'replies']);

// ── المسابقات — عرض فقط ───────────────────────────────────────────────
Route::prefix('competitions')->group(function () {
    Route::get('/',                       [CompetitionController::class, 'index']);
    Route::get('{competition}',           [CompetitionController::class, 'show']);
    Route::get('{competition}/leaderboard', [CompetitionController::class, 'leaderboard']);
});

// ══════════════════════════════════════════════════════════════════════
//  Protected Routes — تحتاج تسجيل دخول
// ══════════════════════════════════════════════════════════════════════
Route::middleware('auth:user-api')->group(function () {

    // ── الحساب ────────────────────────────────────────────────────────
    Route::prefix('auth')->group(function () {
        Route::post('logout',          [AuthController::class, 'logout']);
        Route::get('me',               [AuthController::class, 'me']);
        Route::put('profile',          [AuthController::class, 'updateProfile']);
        Route::put('password',         [AuthController::class, 'updatePassword']);
        Route::put('fcm-token',        [AuthController::class, 'updateFcmToken']);
    });

    // ── إعدادات الصلاة ────────────────────────────────────────────────
    Route::prefix('prayer')->group(function () {
        Route::get('settings',   [PrayerController::class, 'getSettings']);
        Route::put('settings',   [PrayerController::class, 'updateSettings']);
    });

    // ── المجتمع — كتابة ───────────────────────────────────────────────
    Route::post('questions',                        [CommunityController::class, 'storeQuestion']);
    Route::post('questions/{question}/answers',     [CommunityController::class, 'storeAnswer']);
    Route::post('comments',                         [CommunityController::class, 'storeComment']);
    Route::post('like',                             [CommunityController::class, 'toggleLike']);

    // ── المسابقات — مشاركة ────────────────────────────────────────────
    Route::post('competitions/{competition}/start',    [CompetitionController::class, 'start']);
    Route::post('competitions/{competition}/submit',   [CompetitionController::class, 'submit']);
    Route::get('competitions/{competition}/my-result', [CompetitionController::class, 'myResult']);

    // ── المفضلة ───────────────────────────────────────────────────────
    Route::prefix('bookmarks')->group(function () {
        Route::get('quran',           [BookmarkController::class, 'quranList']);
        Route::post('quran',          [BookmarkController::class, 'quranStore']);
        Route::delete('quran/{id}',   [BookmarkController::class, 'quranDestroy']);
        Route::post('toggle',         [BookmarkController::class, 'toggle']);
        Route::get('sermons',         [BookmarkController::class, 'sermons']);
        Route::get('lessons',         [BookmarkController::class, 'lessons']);
    });

});
