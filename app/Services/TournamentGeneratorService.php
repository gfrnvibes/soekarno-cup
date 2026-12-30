<?php

namespace App\Services;

use App\Models\Competition;
use App\Models\CompetitionMatch;
use App\Models\Team;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class TournamentGeneratorService
{
    public static function generate(
        Competition $competition,
        bool $shuffle = true,
        bool $resetExisting = false,
        ?string $defaultVenue = null
    ): int {
        if ($resetExisting) {
            $competition->matches()->delete();
        }

        // Ambil tim yang disetujui di kompetisi, atau fallback ke tim terverifikasi
        $teams = $competition->teams()->wherePivot('is_approved', true)->get();
        if ($teams->count() < 2) {
            $teams = $competition->teams()->get();
        }
        if ($teams->count() < 2) {
            $teams = Team::where('is_verified', true)->get();
        }

        if ($teams->count() < 2) {
            return 0;
        }

        if ($shuffle) {
            $teams = $teams->shuffle()->values();
        }

        $format = $competition->format ?? Competition::FORMAT_GROUP_KNOCKOUT;
        $startDate = ($competition->start_date ? Carbon::parse($competition->start_date) : now()->addDays(2))
            ->setTime(15, 0);

        return match ($format) {
            Competition::FORMAT_KNOCKOUT => static::generateKnockout($competition, $teams->pluck('id')->all(), $startDate, $defaultVenue),
            Competition::FORMAT_ROUND_ROBIN => static::generateRoundRobin($competition, $teams->pluck('id')->all(), 'Klasemen Liga', $startDate, $defaultVenue),
            default => static::generateGroupAndKnockout($competition, $teams, $startDate, $defaultVenue),
        };
    }

    /**
     * Generate single-elimination bracket tree from final backwards so next_match_id is wired cleanly.
     *
     * @param  array<int, int|null>  $teamIds
     */
    public static function generateKnockout(
        Competition $competition,
        array $teamIds,
        Carbon $startDate,
        ?string $defaultVenue = null
    ): int {
        $count = max(2, count($teamIds));
        $bracketSize = 2;
        while ($bracketSize < $count) {
            $bracketSize *= 2;
        }

        $totalRounds = (int) log($bracketSize, 2);
        $padded = array_pad($teamIds, $bracketSize, null);
        $roundMatches = [];
        $created = 0;

        // Build from Final (round = totalRounds) down to Round 1
        for ($round = $totalRounds; $round >= 1; $round--) {
            $matchesInRound = (int) ($bracketSize / (2 ** $round));
            $roundName = static::knockoutRoundName($matchesInRound);
            $roundDate = $startDate->copy()->addDays(($round - 1) * 3);

            for ($pos = 1; $pos <= $matchesInRound; $pos++) {
                $nextMatch = null;
                $nextSlot = null;

                if ($round < $totalRounds) {
                    $parentPos = (int) ceil($pos / 2);
                    $nextMatch = $roundMatches[$round + 1][$parentPos] ?? null;
                    $nextSlot = $pos % 2 === 1 ? 'home' : 'away';
                }

                $homeId = null;
                $awayId = null;
                $status = CompetitionMatch::STATUS_SCHEDULED;
                $homeScore = null;
                $awayScore = null;

                if ($round === 1) {
                    $homeId = $padded[($pos - 1) * 2] ?? null;
                    $awayId = $padded[($pos - 1) * 2 + 1] ?? null;

                    // Handle BYE automatically
                    if ($homeId && ! $awayId) {
                        $status = CompetitionMatch::STATUS_FINISHED;
                        $homeScore = 3;
                        $awayScore = 0;
                    } elseif (! $homeId && $awayId) {
                        $status = CompetitionMatch::STATUS_FINISHED;
                        $homeScore = 0;
                        $awayScore = 3;
                    }
                }

                $match = CompetitionMatch::create([
                    'competition_id' => $competition->id,
                    'home_team_id' => $homeId,
                    'away_team_id' => $awayId,
                    'stage' => CompetitionMatch::STAGE_KNOCKOUT,
                    'group_name' => $roundName,
                    'round_name' => $roundName,
                    'bracket_round' => $round,
                    'bracket_position' => $pos,
                    'next_match_id' => $nextMatch?->id,
                    'next_match_slot' => $nextSlot,
                    'match_date' => $roundDate->copy()->addHours(($pos - 1) * 2),
                    'venue' => $defaultVenue ?: 'Stadion Utama',
                    'home_score' => $homeScore,
                    'away_score' => $awayScore,
                    'status' => $status,
                ]);

                $roundMatches[$round][$pos] = $match;
                $created++;
            }
        }

        return $created;
    }

    /**
     * Generate single round-robin fixtures using the circle method.
     *
     * @param  array<int, int>  $teamIds
     */
    public static function generateRoundRobin(
        Competition $competition,
        array $teamIds,
        string $groupName,
        Carbon $startDate,
        ?string $defaultVenue = null
    ): int {
        $list = array_values($teamIds);
        if (count($list) % 2 !== 0) {
            $list[] = null; // BYE
        }

        $n = count($list);
        $rounds = $n - 1;
        $created = 0;

        for ($r = 0; $r < $rounds; $r++) {
            $dayDate = $startDate->copy()->addDays($r * 2);
            $slotHour = 0;

            for ($i = 0; $i < $n / 2; $i++) {
                $home = $list[$i];
                $away = $list[$n - 1 - $i];

                if ($home === null || $away === null) {
                    continue;
                }

                CompetitionMatch::create([
                    'competition_id' => $competition->id,
                    'home_team_id' => $home,
                    'away_team_id' => $away,
                    'stage' => CompetitionMatch::STAGE_GROUP,
                    'group_name' => $groupName,
                    'round_name' => 'Matchday ' . ($r + 1),
                    'match_date' => $dayDate->copy()->addHours($slotHour * 2),
                    'venue' => $defaultVenue ?: 'Stadion Utama',
                    'status' => CompetitionMatch::STATUS_SCHEDULED,
                ]);

                $slotHour++;
                $created++;
            }

            // Rotate all except first element
            $fixed = array_shift($list);
            $last = array_pop($list);
            array_unshift($list, $last);
            array_unshift($list, $fixed);
        }

        return $created;
    }

    /**
     * Split teams into groups, generate round-robin per group, and pre-build empty knockout bracket.
     */
    public static function generateGroupAndKnockout(
        Competition $competition,
        Collection $teams,
        Carbon $startDate,
        ?string $defaultVenue = null
    ): int {
        $groupCount = max(1, min((int) ($competition->group_count ?: 2), (int) floor($teams->count() / 2)));
        $advancePerGroup = max(1, (int) ($competition->advance_per_group ?: 2));

        $groups = [];
        foreach ($teams->values() as $idx => $team) {
            $gIndex = $idx % $groupCount;
            $groups[$gIndex][] = $team->id;
        }

        $created = 0;
        $letters = range('A', 'Z');
        foreach ($groups as $gIndex => $teamIds) {
            $groupName = 'Grup ' . ($letters[$gIndex] ?? ($gIndex + 1));
            $created += static::generateRoundRobin(
                $competition,
                $teamIds,
                $groupName,
                $startDate->copy()->addHours($gIndex),
                $defaultVenue
            );
        }

        // Pre-create empty knockout bracket slots (TBD vs TBD)
        $knockoutSlots = max(2, $groupCount * $advancePerGroup);
        $emptySeeds = array_fill(0, $knockoutSlots, null);
        $knockoutStart = $startDate->copy()->addDays(10);
        $created += static::generateKnockout($competition, $emptySeeds, $knockoutStart, $defaultVenue);

        return $created;
    }

    /**
     * Populate Round 1 of knockout bracket using top teams from finished group standings.
     */
    public static function seedKnockoutFromStandings(Competition $competition): int
    {
        $groupMatches = $competition->matches()
            ->where('stage', CompetitionMatch::STAGE_GROUP)
            ->with(['homeTeam', 'awayTeam'])
            ->get();

        $standings = StandingsService::compute($groupMatches);
        if (empty($standings)) {
            return 0;
        }

        $advance = max(1, (int) ($competition->advance_per_group ?: 2));
        $groups = array_values($standings);
        $seeded = [];

        // Cross-seed pairs (Grup A #1 vs Grup B #2, Grup B #1 vs Grup A #2, ...)
        for ($i = 0; $i < count($groups); $i += 2) {
            $gA = $groups[$i] ?? [];
            $gB = $groups[$i + 1] ?? [];

            if (! empty($gB) && $advance >= 2) {
                $seeded[] = $gA[0]['team_id'] ?? null;
                $seeded[] = $gB[1]['team_id'] ?? null;
                $seeded[] = $gB[0]['team_id'] ?? null;
                $seeded[] = $gA[1]['team_id'] ?? null;
            } else {
                for ($k = 0; $k < $advance; $k++) {
                    if (isset($gA[$k]['team_id'])) {
                        $seeded[] = $gA[$k]['team_id'];
                    }
                    if (isset($gB[$k]['team_id'])) {
                        $seeded[] = $gB[$k]['team_id'];
                    }
                }
            }
        }

        $roundOne = $competition->matches()
            ->where('stage', CompetitionMatch::STAGE_KNOCKOUT)
            ->where('bracket_round', 1)
            ->orderBy('bracket_position')
            ->get();

        $updated = 0;
        foreach ($roundOne as $idx => $match) {
            $homeId = $seeded[$idx * 2] ?? null;
            $awayId = $seeded[$idx * 2 + 1] ?? null;
            $match->update([
                'home_team_id' => $homeId,
                'away_team_id' => $awayId,
            ]);
            $updated++;
        }

        return $updated;
    }

    public static function knockoutRoundName(int $matchesInRound): string
    {
        return match ($matchesInRound) {
            1 => 'Final',
            2 => 'Semifinal',
            4 => 'Perempat Final',
            8 => '16 Besar',
            16 => '32 Besar',
            default => "Babak {$matchesInRound}",
        };
    }
}
