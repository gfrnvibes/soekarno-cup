<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompetitionPhase extends Model
{

    protected $fillable = [
        'competition_id',
        'phase_name',
        'phase_code',   
        'start_date',
        'description',
        'end_date',
    ];
        
    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
    ];

    public function competition()
    {
        return $this->belongsTo(Competition::class);
    }

    // Cek apakah fase sedang berlangsung
    public function isOpen(): bool
    {
        return now()->between($this->start_date, $this->end_date);
    }
    
    // Cek apakah fase sudah lewat
    public function isExpired(): bool
    {
        return now()->gt($this->end_date);
    }
}
