<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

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
        'title',
        'banner',
        'logo',
        'description',
        'theme_color',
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

    public function phases()
    {
        return $this->hasMany(CompetitionPhase::class);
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
