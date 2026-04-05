<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompetitionParticipantAnswer extends Model
{
    use HasFactory;

    protected $fillable = ['participant_id', 'question_id', 'chosen_option', 'is_correct'];

    protected $casts = [
        'is_correct'    => 'boolean',
        'chosen_option' => 'integer',
    ];

    public function participant()
    {
        return $this->belongsTo(CompetitionParticipant::class, 'participant_id');
    }

    public function question()
    {
        return $this->belongsTo(CompetitionQuestion::class, 'question_id');
    }
}
