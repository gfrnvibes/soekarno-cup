<?php

namespace App\Filament\Resources\Staff\Pages;

use App\Filament\Resources\Staff\StaffResource;
use App\Models\Competition;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Contracts\Support\Htmlable;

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

        if ($user->hasRole('admin')) {
            return __('Daftar Staff Tim');
        }

        $teamName = $user->team?->name;

        return $teamName 
            ? "Pendaftaran Official {$teamName}" 
            : "Pendaftaran Official";
    }
}
