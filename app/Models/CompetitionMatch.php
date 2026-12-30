<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class CompetitionMatch extends Model
{
    use LogsActivity;

    public const STATUS_SCHEDULED = 'scheduled';
    public const STATUS_LIVE = 'live';
    public const STATUS_FINISHED = 'finished';
    public const STATUS_POSTPONED = 'postponed';

    protected $fillable = [
        'competition_id',
        'home_team_id',
        'away_team_id',
        'group_name',
        'round_name',
        'match_date',
        'venue',
        'home_score',
        'away_score',
        'status',
        'notes',
    ];

    protected $casts = [
        'match_date' => 'datetime',
        'home_score' => 'integer',
        'away_score' => 'integer',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['home_team_id', 'away_team_id', 'match_date', 'venue', 'home_score', 'away_score', 'status'])
            ->logOnlyDirty()
            ->dontLogEmptyChanges();
    }

    public static function statusOptions(): array
    {
        return [
            self::STATUS_SCHEDULED => 'Terjadwal',
            self::STATUS_LIVE => 'Sedang Berlangsung (LIVE)',
            self::STATUS_FINISHED => 'Selesai',
            self::STATUS_POSTPONED => 'Ditunda',
        ];
    }

    public function getStatusLabelAttribute(): string
    {
        return static::statusOptions()[$this->status] ?? ucfirst($this->status);
    }

    public function competition(): BelongsTo
    {
        return $this->belongsTo(Competition::class);
    }

    public function homeTeam(): BelongsTo
    {
        return $this->belongsTo(Team::class, 'home_team_id');
    }

    public function awayTeam(): BelongsTo
    {
        return $this->belongsTo(Team::class, 'away_team_id');
    }
}
