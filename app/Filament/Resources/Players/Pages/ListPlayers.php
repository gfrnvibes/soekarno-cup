<?php

namespace App\Filament\Resources\Players\Pages;

use App\Filament\Resources\Players\PlayerResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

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

        // 1. Jika Admin, tampilkan judul default
        if ($user->hasRole('admin')) {
            return __('Daftar Pemain');
        }

        // 2. Jika bukan Admin (Staff)
        $teamName = $user->team?->name;

        // Jika punya tim, tampilkan "Staff + Nama Tim", jika tidak ada tampilkan "Staff" saja
        return $teamName 
            ? "Pendaftaran Pemain {$teamName}" 
            : "Pendaftaran Pemain";
    }
}
