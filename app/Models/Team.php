<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
        protected $fillable = [
            'user_id',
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
}
