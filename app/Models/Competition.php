<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Competition extends Model
{
    protected $fillable = [
        'name',
        'level',
        'season_year',
        'start_date',
        'end_date',
        'is_active',
        // 
        // 'title',
        // 'banner',
        // 'logo',
        // 'description',
        // 'theme_color',
    ];

    protected $casts = [
        'season_year' => 'integer',
        'start_date' => 'date',
        'end_date' => 'date',
        'is_active' => 'boolean',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    // Many-to-Many dengan Team
    public function teams()
    {
        return $this->belongsToMany(Team::class)
            ->withPivot(['is_approved'])
            ->withTimestamps();
    }

    public function players()
    {
        return $this->belongsToMany(Player::class, 'competition_player')
            ->withPivot(['is_approved', 'note'])
            ->withTimestamps();
    }

    public function staffs()
    {
        return $this->belongsToMany(Staff::class, 'competition_staff')
            ->withPivot(['is_approved', 'note'])
            ->withTimestamps();
    }

    public function phases()
    {
        return $this->hasMany(CompetitionPhase::class);
    }

    public function matches()
    {
        return $this->hasMany(CompetitionMatch::class);
    }

    public function hasOpenPhase(): bool
    {
        return $this->phases()
            ->where('end_date', '>=', now())
            ->exists();
    }

    public function latestPhaseEndDate(): ?\Illuminate\Support\Carbon
    {
        return $this->phases()
            ->orderByDesc('end_date')
            ->value('end_date');
    }

    public function getSlugAttribute()
    {
        return Str::slug($this->name);
    }

    // // One-to-Many Match
    // public function matches()
    // {
    //     return $this->hasMany(MatchModel::class);
    //     // NOTE: jangan pakai "Match" karena bentrok reserved keyword PHP
    // }

    // // One-to-Many Sponsor
    // public function sponsors()
    // {
    //     return $this->hasMany(Sponsor::class);
    // }

    // // One-to-Many Category
    // public function categories()
    // {
    //     return $this->hasMany(CompetitionCategory::class);
    // }

    // // One-to-Many Standing
    // public function standings()
    // {
    //     return $this->hasMany(Standing::class);
    // }
}
