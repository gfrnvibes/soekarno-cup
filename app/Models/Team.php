<?php

namespace App\Models;

use App\Models\Player;
use App\Models\Staff;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Team extends Model
{
        protected $fillable = [
            'user_id',
            // 'competition_id',
            'name',
            'asal_daerah',
            'verification_notes',
            'is_verified',
        ];

        // is verified cast to boolean
        protected $casts = [
            'is_verified' => 'boolean',
        ];

        public function user()
        {
            return $this->belongsTo(User::class);
        }

        public function staffs()
        {
            return $this->hasMany(Staff::class);

        }

        // relasi ke player
        public function players()
        {
            return $this->hasMany(Player::class);
        }

        public function competitions(): BelongsToMany
        {
            return $this->belongsToMany(Competition::class)
                ->withPivot('is_approved')
                ->withTimestamps();
        }
}
