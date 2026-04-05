<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Competition extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'description', 'prize', 'prize_image',
        'starts_at', 'ends_at', 'time_limit_minutes', 'status', 'participants_count',
    ];

    protected $casts = [
        'starts_at'          => 'datetime',
        'ends_at'            => 'datetime',
        'participants_count' => 'integer',
        'time_limit_minutes' => 'integer',
    ];

    public function questions()
    {
        return $this->hasMany(CompetitionQuestion::class)->orderBy('sort_order');
    }

    public function participants()
    {
        return $this->hasMany(CompetitionParticipant::class);
    }

    public function leaderboard()
    {
        return $this->hasMany(CompetitionParticipant::class)
            ->orderByDesc('score')
            ->orderBy('time_taken_seconds');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active')
            ->where('starts_at', '<=', now())
            ->where('ends_at', '>=', now());
    }

    public function isActive(): bool
    {
        return $this->status === 'active'
            && now()->between($this->starts_at, $this->ends_at);
    }
}
