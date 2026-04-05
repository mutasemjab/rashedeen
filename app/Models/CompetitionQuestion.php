<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompetitionQuestion extends Model
{
    use HasFactory;

    protected $fillable = [
        'competition_id', 'question', 'surah_number', 'ayah_number',
        'options', 'correct_option', 'points', 'sort_order',
    ];

    protected $casts = [
        'options'        => 'array',
        'correct_option' => 'integer',
        'points'         => 'integer',
    ];

    protected $hidden = ['correct_option'];  // hidden from API responses to prevent cheating

    public function competition()
    {
        return $this->belongsTo(Competition::class);
    }

    public function participantAnswers()
    {
        return $this->hasMany(CompetitionParticipantAnswer::class, 'question_id');
    }
}
