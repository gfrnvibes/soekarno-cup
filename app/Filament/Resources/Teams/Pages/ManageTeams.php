<?php

namespace App\Filament\Resources\Teams\Pages;

use App\Filament\Resources\Teams\TeamResource;
use App\Models\Competition;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ManageTeams extends ManageRecords
{
    protected static string $resource = TeamResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->modalWidth('md')
                ->label('Buat Tim Baru')
                ->closeModalByClickingAway(false),
        ];
    }

    // public function getTabs(): array
    // {
    //     $tabs = [
    //         'all' => Tab::make('Semua'),

    //     ];

    //     $competitions = Competition::withCount([
    //         'teams as teams_count' => fn ($q) =>
    //             $q->where('competition_team.is_approved', true)
    //     ])
    //     ->having('teams_count', '>', 0)
    //     ->get();

    //     foreach ($competitions as $competition) {
    //         $tabs[Str::slug($competition->name)] = Tab::make($competition->name)
    //             ->badge($competition->teams_count)
    //             ->modifyQueryUsing(fn (Builder $query) =>
    //                 $query->whereHas('competitions', function ($q) use ($competition) {
    //                     $q->where('competitions.id', $competition->id)
    //                     ->where('competition_team.is_approved', true);
    //                 })
    //             );
    //     }

    //     $hasApprovedTeam = DB::table('competition_team')
    //         ->where('is_approved', true)
    //         ->exists();

    //     if ($hasApprovedTeam) {
    //         $tabs['tanpa_kompetisi'] = Tab::make('Tidak Mengikuti Kompetisi')
    //             ->modifyQueryUsing(fn (Builder $query) =>
    //                 $query->whereDoesntHave('competitions')
    //             );
    //     }

    //     return $tabs;
    // }

}
