<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Official extends Model
{
    protected $fillable = [
        'name',
        'position',
        'organization',
        'photo',
        'placement',
        'quote',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public const PLACEMENT_HERO = 'hero';
    public const PLACEMENT_GREETING = 'greeting';
    public const PLACEMENT_GRID = 'grid';

    public static function placementOptions(): array
    {
        return [
            self::PLACEMENT_HERO => 'Pejabat Utama (Hero)',
            self::PLACEMENT_GREETING => 'Pejabat Sambutan',
            self::PLACEMENT_GRID => 'Jajaran Pejabat (Grid)',
        ];
    }

    public function getPhotoUrlAttribute(): ?string
    {
        if (! $this->photo) {
            return null;
        }

        return asset('storage/' . ltrim($this->photo, '/'));
    }
}
