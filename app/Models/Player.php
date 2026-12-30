<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Image\Enums\Fit;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Player extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $fillable = [
        'team_id', 
        'position_id',
        'province_id',
        'regency_id',
        'name', 
        'nik', 
        'back_number',
        'province',
        'regency',
        'verification_notes',
        'is_verified',
    ];

    // is verified cast to boolean
    protected $casts = [    
        'is_verified' => 'boolean',
    ];

    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    public function position()
    {
        return $this->belongsTo(Position::class);
    }

    public function competitions()
    {
        return $this->belongsToMany(Competition::class, 'competition_player')
            ->withTimestamps();
    }

    public function province()
    {
        return $this->belongsTo(Province::class, 'province_id');
    }

    public function regency()
    {
        return $this->belongsTo(Regency::class, 'regency_id');
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        $this
            ->addMediaConversion('preview')
            ->fit(Fit::Contain, 300, 300)
            ->nonQueued();
    }
}
