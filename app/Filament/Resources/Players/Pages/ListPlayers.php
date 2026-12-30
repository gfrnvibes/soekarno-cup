<?php

namespace App\Filament\Resources\Players\Pages;

use App\Filament\Resources\Players\PlayerResource;
use App\Models\Competition;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Contracts\Database\Eloquent\Builder;

class ListPlayers extends ListRecords
{
    protected static string $resource = PlayerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Buat Pemain Baru'),
        ];
    }

    public function getTitle(): string | \Illuminate\Contracts\Support\Htmlable
    {
        $user = auth()->user();

        if ($user->hasRole('admin')) {
            return __('Daftar Pemain');
        }

        $teamName = $user->team?->name;

        return $teamName 
            ? "Pendaftaran Pemain {$teamName}" 
            : "Pendaftaran Pemain";
    }

    // hanya bisa diakses user yang sedang login
    
}
