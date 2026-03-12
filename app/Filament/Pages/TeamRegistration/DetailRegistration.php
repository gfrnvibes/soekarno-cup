<?php

namespace App\Filament\Pages\TeamRegistration;

use App\Livewire\CompetitionPlayerTable;
use App\Livewire\CompetitionStaffTable;
use App\Models\Competition;
use Filament\Pages\Page;
use Filament\Panel;
use Illuminate\Contracts\Support\Htmlable;

class DetailRegistration extends Page
{
    protected string $view = 'filament.pages.team-registration.detail-registration';
    protected static bool $shouldRegisterNavigation = false;

    // 1. TAMBAHKAN PROPERTY INI agar Livewire bisa menangkap {record} dari URL
    public $record;
    public ?Competition $competition = null;

    public static function getRoutePath(Panel $panel): string
    {
        // Sebaiknya hilangkan slash (/) di awal agar konsisten dengan standar rute Filament
        return 'detail-registration/{record}';
    }

    // 2. Tangkap parameter di mount()
    public function mount($record): void
    {
        $this->record = $record;
        $this->competition = Competition::findOrFail($record);
    }

    protected function getHeaderWidgets(): array
    {
        return [
            CompetitionPlayerTable::class,
            CompetitionStaffTable::class,
        ];
    }

    public function getWidgetData(): array
    {
        return [
            // 3. Pastikan ID dikirim dengan benar ke Widget
            'competitionId' => $this->competition?->id,
        ];
    }

    public function getTitle(): string|Htmlable
    {
        $competitionName = $this->competition?->name;

        return $competitionName ? "Detail Pendaftaran {$competitionName}" : 'Detail Pendaftaran';
    }
}
