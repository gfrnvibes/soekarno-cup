<?php

namespace App\Filament\Widgets;

use App\Models\Team;
use App\Models\Staff;
use App\Models\Player;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        return [
            Stat::make('Tim Mendaftar', Team::query()->count())
                ->color('success'),
            Stat::make('Staf Terdaftar', Staff::query()->count()),
            Stat::make('Pemain Terdaftar', Player::query()->count()),

            Stat::make('Tim Diverifikasi', Team::where('is_verified', true)->count())
                ->color('success'),
            Stat::make('Staf Diverifikasi', Staff::where('is_verified', true)->count())
                ->color('success'),
            Stat::make('Pemain Diverifikasi', Player::where('is_verified', true)->count())
                ->color('success'),
        ];
    }
}
