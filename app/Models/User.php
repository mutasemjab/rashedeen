<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'phone', 'password',
        'avatar', 'address', 'country', 'city',
        'points', 'fcm_token', 'notifications_enabled', 'status',
    ];

    protected $hidden = ['password', 'remember_token', 'fcm_token'];

    protected $casts = [
        'notifications_enabled' => 'boolean',
        'points'                => 'integer',
    ];

    // ─── Relationships ───────────────────────────────────────────────

    public function questions()
    {
        return $this->hasMany(Question::class);
    }

    public function answers()
    {
        return $this->hasMany(Answer::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function likes()
    {
        return $this->hasMany(Like::class);
    }

    public function bookmarks()
    {
        return $this->hasMany(Bookmark::class);
    }

    public function quranBookmarks()
    {
        return $this->hasMany(QuranBookmark::class);
    }

    public function prayerSettings()
    {
        return $this->hasOne(PrayerSetting::class);
    }

    public function competitionParticipations()
    {
        return $this->hasMany(CompetitionParticipant::class);
    }

    // ─── Scopes ──────────────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    // ─── Helpers ─────────────────────────────────────────────────────

    public function addPoints(int $amount): void
    {
        $this->increment('points', $amount);
    }

    public function isBanned(): bool
    {
        return $this->status === 'banned';
    }

    public function getAvatarUrlAttribute(): ?string
    {
        return $this->avatar ? asset('storage/' . $this->avatar) : null;
    }
}
