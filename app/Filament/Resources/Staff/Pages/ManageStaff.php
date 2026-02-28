<?php

namespace App\Filament\Resources\Staff\Pages;

use Filament\Actions\CreateAction;
use Illuminate\Contracts\Support\Htmlable;
use Filament\Resources\Pages\ManageRecords;
use App\Filament\Resources\Staff\StaffResource;

class ManageStaff extends ManageRecords
{
    protected static string $resource = StaffResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Buat Official Baru')
                ->closeModalByClickingAway(false),
        ];
    }


    public function getTitle(): string | Htmlable
    {
        $user = auth()->user();

        // 1. Jika Admin, tampilkan judul default
        if ($user->hasRole('admin')) {
            return __('Daftar Staff Tim');
        }

        // 2. Jika bukan Admin (Staff)
        $teamName = $user->team?->name;

        // Jika punya tim, tampilkan "Staff + Nama Tim", jika tidak ada tampilkan "Staff" saja
        return $teamName 
            ? "Pendaftaran Official {$teamName}" 
            : "Pendaftaran Official";
    }
}
