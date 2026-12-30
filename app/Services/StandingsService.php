<?php

namespace App\Services;

use App\Models\CompetitionMatch;
use Illuminate\Support\Collection;

class StandingsService
{
    /**
     * Compute standings grouped by group_name from finished matches.
     *
     * @param  Collection<int, CompetitionMatch>  $matches
     * @return array<string, array<int, array<string, mixed>>>
     */
    public static function compute(Collection $matches): array
    {
        $finished = $matches->filter(
            fn (CompetitionMatch $m): bool => $m->status === CompetitionMatch::STATUS_FINISHED
                && $m->home_score !== null
                && $m->away_score !== null
                && $m->homeTeam !== null
                && $m->awayTeam !== null
        );

        if ($finished->isEmpty()) {
            return [];
        }

        $grouped = [];

        foreach ($finished as $match) {
            $group = trim((string) ($match->group_name ?: 'Klasemen Umum'));

            foreach ([$match->homeTeam, $match->awayTeam] as $team) {
                if (! isset($grouped[$group][$team->id])) {
                    $grouped[$group][$team->id] = [
                        'team_id' => $team->id,
                        'team_name' => $team->name,
                        'asal_daerah' => $team->asal_daerah,
                        'played' => 0,
                        'won' => 0,
                        'drawn' => 0,
                        'lost' => 0,
                        'gf' => 0,
                        'ga' => 0,
                        'gd' => 0,
                        'points' => 0,
                    ];
                }
            }

            $home = &$grouped[$group][$match->home_team_id];
            $away = &$grouped[$group][$match->away_team_id];

            $home['played']++;
            $away['played']++;
            $home['gf'] += $match->home_score;
            $home['ga'] += $match->away_score;
            $away['gf'] += $match->away_score;
            $away['ga'] += $match->home_score;

            if ($match->home_score > $match->away_score) {
                $home['won']++;
                $home['points'] += 3;
                $away['lost']++;
            } elseif ($match->home_score < $match->away_score) {
                $away['won']++;
                $away['points'] += 3;
                $home['lost']++;
            } else {
                $home['drawn']++;
                $away['drawn']++;
                $home['points'] += 1;
                $away['points'] += 1;
            }

            $home['gd'] = $home['gf'] - $home['ga'];
            $away['gd'] = $away['gf'] - $away['ga'];
            unset($home, $away);
        }

        foreach ($grouped as $group => $rows) {
            $list = array_values($rows);
            usort($list, function (array $a, array $b): int {
                return [$b['points'], $b['gd'], $b['gf'], $a['team_name']]
                    <=> [$a['points'], $a['gd'], $a['gf'], $b['team_name']];
            });
            $grouped[$group] = $list;
        }

        ksort($grouped);

        return $grouped;
    }
}
