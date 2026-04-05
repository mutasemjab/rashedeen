<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuranBookmark extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'surah_number', 'ayah_number', 'label'];

    protected $casts = [
        'surah_number' => 'integer',
        'ayah_number'  => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
