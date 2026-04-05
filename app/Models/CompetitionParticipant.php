<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompetitionParticipant extends Model
{
    use HasFactory;

    protected $fillable = [
        'competition_id', 'user_id', 'score', 'correct_answers',
        'total_questions', 'time_taken_seconds', 'completed_at',
    ];

    protected $casts = [
        'completed_at' => 'datetime',
        'score'        => 'integer',
    ];

    public function competition()
    {
        return $this->belongsTo(Competition::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function answers()
    {
        return $this->hasMany(CompetitionParticipantAnswer::class, 'participant_id');
    }

    public function isCompleted(): bool
    {
        return $this->completed_at !== null;
    }
}
