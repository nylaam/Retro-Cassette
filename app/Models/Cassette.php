<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cassette extends Model
{
    /** Warna cangkang yang tersedia: kunci => [nama, hex]. Satu sumber untuk validasi, form, dan SVG. */
    public const COLORS = [
        'coral' => ['name' => 'Koral', 'hex' => '#ce543d'],
        'teal' => ['name' => 'Teal', 'hex' => '#28645d'],
        'purple' => ['name' => 'Ungu', 'hex' => '#82719b'],
        'mustard' => ['name' => 'Emas', 'hex' => '#d4a440'],
    ];

    /** Visibilitas: kunci => [label, keterangan]. */
    public const VISIBILITIES = [
        'private' => ['label' => 'Privat', 'hint' => 'Hanya saya'],
        'friends' => ['label' => 'Teman', 'hint' => 'Teman saya'],
        'public' => ['label' => 'Publik', 'hint' => 'Semua user'],
    ];

    protected $fillable = ['title', 'color', 'note', 'visibility', 'sticker_style'];

    public static function colorHex(?string $color): string
    {
        // 'gold' dipertahankan sebagai alias lama dari 'mustard'
        $color = $color === 'gold' ? 'mustard' : $color;

        return self::COLORS[$color]['hex'] ?? self::COLORS['teal']['hex'];
    }

    public static function visibilityLabel(?string $visibility): string
    {
        return self::VISIBILITIES[$visibility]['label'] ?? self::VISIBILITIES['private']['label'];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function tracks()
    {
        return $this->hasMany(Track::class);
    }
}
