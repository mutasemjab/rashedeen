<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PrayerSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'city', 'country', 'latitude', 'longitude',
        'calculation_method',
        'notify_fajr', 'notify_dhuhr', 'notify_asr', 'notify_maghrib', 'notify_isha',
        'notify_morning_adhkar', 'notify_evening_adhkar',
        'notify_before_minutes',
    ];

    protected $casts = [
        'notify_fajr'           => 'boolean',
        'notify_dhuhr'          => 'boolean',
        'notify_asr'            => 'boolean',
        'notify_maghrib'        => 'boolean',
        'notify_isha'           => 'boolean',
        'notify_morning_adhkar' => 'boolean',
        'notify_evening_adhkar' => 'boolean',
        'latitude'              => 'float',
        'longitude'             => 'float',
        'notify_before_minutes' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
