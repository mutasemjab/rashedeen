<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Adhkar extends Model
{
    use HasFactory;

    protected $table = 'adhkars';

    protected $fillable = [
        'category_id', 'text', 'transliteration', 'translation',
        'virtue', 'source', 'repeat_count', 'audio_url', 'sort_order',
    ];

    protected $casts = [
        'repeat_count' => 'integer',
        'sort_order'   => 'integer',
    ];

    public function category()
    {
        return $this->belongsTo(AdhkarCategory::class, 'category_id');
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order');
    }
}
