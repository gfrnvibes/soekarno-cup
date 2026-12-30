<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompetitionTeam extends Model
{
    protected $table = 'competition_team';
    
    public $incrementing = true;

    public function competition() { return $this->belongsTo(Competition::class); }
    public function team() { return $this->belongsTo(Team::class); }
}
