<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Track extends Model
{
    protected $fillable = [
        'title', 'artist', 'duration_sec',
        'source_type', 'source_id', 'side', 'position',
    ];

    public function cassette()
    {
        return $this->belongsTo(Cassette::class);
    }

    // Urutan putar: sisi A dulu lalu B, lalu urutan di dalam sisi
    public function scopeUrut($query)
    {
        return $query->orderBy('side')->orderBy('position');
    }
}