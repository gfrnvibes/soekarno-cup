<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompetitionStaff extends Model
{
    protected $table = 'competition_staff';
    
    public $incrementing = true;

    protected $fillable = [
        'competition_id',
        'staff_id',
        'is_approved',
        'note',
    ];

    public function competition() { return $this->belongsTo(Competition::class); }
    public function staff() { return $this->belongsTo(Staff::class); }
}
