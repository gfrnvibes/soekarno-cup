<?php

namespace App\Filament\Widgets;

use App\Models\Player;
use App\Models\Staff;
use App\Models\Team;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class StatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    public function getColumns(): int | array
    {
        return [
            'sm' => 6,
            'md' => 6,
            'xl' => 6,
        ];
    }

    protected function getStats(): array
    {
        $user = Auth::user();
        $isAdmin = $user && $user->hasRole('admin');

        $teamBase = Team::query();
        $staffBase = Staff::query();
        $playerBase = Player::query();

        if (! $isAdmin && $user) {
            // Team: filter by user_id if column exists
            if (Schema::hasColumn((new Team)->getTable(), 'user_id')) {
                $teamBase->where('user_id', $user->id);
            }

            // Staff: prefer direct user_id, otherwise filter by related team.user_id
            if (Schema::hasColumn((new Staff)->getTable(), 'user_id')) {
                $staffBase->where('user_id', $user->id);
            } elseif (Schema::hasColumn((new Staff)->getTable(), 'team_id')) {
                $staffBase->whereHas('team', fn($q) => $q->where('user_id', $user->id));
            }

            // Player: prefer direct user_id, otherwise filter by related team.user_id
            if (Schema::hasColumn((new Player)->getTable(), 'user_id')) {
                $playerBase->where('user_id', $user->id);
            } elseif (Schema::hasColumn((new Player)->getTable(), 'team_id')) {
                $playerBase->whereHas('team', fn($q) => $q->where('user_id', $user->id));
            }
        }

        $teamsTotal = (clone $teamBase)->count();
        $teamsVerified = (clone $teamBase)->where('is_verified', true)->count();

        $staffTotal = (clone $staffBase)->count();
        $staffVerified = (clone $staffBase)->where('is_verified', true)->count();

        $playersTotal = (clone $playerBase)->count();
        $playersVerified = (clone $playerBase)->where('is_verified', true)->count();

        return [
            Stat::make('Tim Mendaftar', $teamsTotal)->color('success')->visible(fn () => $isAdmin),
            Stat::make('Staf Terdaftar', $staffTotal),
            Stat::make('Pemain Terdaftar', $playersTotal),

            Stat::make('Tim Diverifikasi', $teamsVerified)->color('success')->visible(fn () => $isAdmin),
            Stat::make('Staf Diverifikasi', $staffVerified)->color('success'),
            Stat::make('Pemain Diverifikasi', $playersVerified)->color('success'),
        ];
    }
}
