<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sermon extends Model
{
    use HasFactory;

    protected $fillable = [
        'sheikh_id', 'title', 'description', 'video_url',
        'thumbnail', 'sermon_date', 'views', 'duration_seconds', 'is_published',
    ];

    protected $casts = [
        'sermon_date'  => 'date',
        'is_published' => 'boolean',
        'views'        => 'integer',
    ];

    public function sheikh()
    {
        return $this->belongsTo(Sheikh::class);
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

    public function incrementViews(): void
    {
        $this->increment('views');
    }

    public function getThumbnailUrlAttribute(): ?string
    {
        return $this->thumbnail ? asset('storage/' . $this->thumbnail) : null;
    }
}
