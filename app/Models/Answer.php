<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Answer extends Model
{
    use HasFactory;

    protected $fillable = [
        'question_id', 'user_id', 'body', 'is_best', 'is_published', 'likes_count',
    ];

    protected $casts = [
        'is_best'      => 'boolean',
        'is_published' => 'boolean',
        'likes_count'  => 'integer',
    ];

    public function question()
    {
        return $this->belongsTo(Question::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function comments()
    {
        return $this->morphMany(Comment::class, 'commentable');
    }

    public function likes()
    {
        return $this->morphMany(Like::class, 'likeable');
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    /**
     * Mark this answer as the best and update the question status.
     */
    public function markAsBest(): void
    {
        $this->question->answers()->update(['is_best' => false]);
        $this->update(['is_best' => true]);
        $this->question->update(['is_answered' => true]);
    }
}
