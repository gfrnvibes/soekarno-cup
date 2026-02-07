<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Player extends Model
{
    protected $fillable = [
        'team_id', 
        'name', 
        'nik', 
        'back_number',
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
}
