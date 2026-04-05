<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lesson extends Model
{
    use HasFactory;

    protected $fillable = [
        'sheikh_id', 'category_id', 'title', 'description', 'video_url',
        'thumbnail', 'episode_number', 'series_name', 'duration_seconds',
        'views', 'is_published',
    ];

    protected $casts = [
        'is_published'   => 'boolean',
        'views'          => 'integer',
        'episode_number' => 'integer',
    ];

    public function sheikh()
    {
        return $this->belongsTo(Sheikh::class);
    }

    public function category()
    {
        return $this->belongsTo(LessonCategory::class, 'category_id');
    }

    public function comments()
    {
        return $this->morphMany(Comment::class, 'commentable');
    }

    public function likes()
    {
        return $this->morphMany(Like::class, 'likeable');
    }

    public function bookmarks()
    {
        return $this->morphMany(Bookmark::class, 'bookmarkable');
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    public function scopeBySeries($query, string $series)
    {
        return $query->where('series_name', $series)->orderBy('episode_number');
    }

    public function incrementViews(): void
    {
        $this->increment('views');
    }

    public function getThumbnailUrlAttribute(): ?string
    {
        return $this->thumbnail ? asset('storage/' . $this->thumbnail) : null;
    }
}
