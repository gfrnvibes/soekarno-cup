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

    public const STAGE_GROUP = 'group';
    public const STAGE_KNOCKOUT = 'knockout';

    protected $fillable = [
        'competition_id',
        'home_team_id',
        'away_team_id',
        'group_name',
        'round_name',
        'stage',
        'bracket_round',
        'bracket_position',
        'next_match_id',
        'next_match_slot',
        'match_date',
        'venue',
        'home_score',
        'away_score',
        'home_penalty',
        'away_penalty',
        'status',
        'notes',
    ];

    protected $casts = [
        'match_date' => 'datetime',
        'home_score' => 'integer',
        'away_score' => 'integer',
        'home_penalty' => 'integer',
        'away_penalty' => 'integer',
        'bracket_round' => 'integer',
        'bracket_position' => 'integer',
    ];

    protected static function booted(): void
    {
        static::saved(function (CompetitionMatch $match): void {
            if ($match->status !== self::STATUS_FINISHED || ! $match->next_match_id || ! $match->next_match_slot) {
                return;
            }

            $winnerId = $match->winnerTeamId();
            if (! $winnerId) {
                return;
            }

            $column = $match->next_match_slot === 'home' ? 'home_team_id' : 'away_team_id';
            $next = static::find($match->next_match_id);
            if ($next && (int) $next->{$column} !== $winnerId) {
                $next->update([$column => $winnerId]);
            }
        });
    }

    public function winnerTeamId(): ?int
    {
        if ($this->home_team_id && ! $this->away_team_id && $this->status === self::STATUS_FINISHED) {
            return (int) $this->home_team_id;
        }

        if ($this->away_team_id && ! $this->home_team_id && $this->status === self::STATUS_FINISHED) {
            return (int) $this->away_team_id;
        }

        if ($this->home_score === null || $this->away_score === null) {
            return null;
        }

        if ($this->home_score > $this->away_score) {
            return $this->home_team_id ? (int) $this->home_team_id : null;
        }

        if ($this->away_score > $this->home_score) {
            return $this->away_team_id ? (int) $this->away_team_id : null;
        }

        if ($this->home_penalty !== null && $this->away_penalty !== null && $this->home_penalty !== $this->away_penalty) {
            return $this->home_penalty > $this->away_penalty
                ? ($this->home_team_id ? (int) $this->home_team_id : null)
                : ($this->away_team_id ? (int) $this->away_team_id : null);
        }

        return null;
    }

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

    public function nextMatch(): BelongsTo
    {
        return $this->belongsTo(self::class, 'next_match_id');
    }
}
