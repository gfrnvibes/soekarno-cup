<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompetitionPlayer extends Model
{
    protected $table = 'competition_player';
    
    public $incrementing = true;

    protected $fillable = [
        'competition_id',
        'player_id',
        'is_approved',
        'note',
    ];

    public function competition() { return $this->belongsTo(Competition::class); }
    public function player() { return $this->belongsTo(Player::class); }
}
