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

    public $record;
    public ?Competition $competition = null;

    public function getBreadcrumbs(): array
    {
        return [
            route('filament.admin.resources.competitions.index') => 'Kompetisi',
            '#' => "Detail {$this->competition->teamname}",
        ];
    }

    public static function getRoutePath(Panel $panel): string
    {
        return 'detail-registration/{record}';
    }

    public function mount($record): void
    {
        $this->record = $record;
        $this->competition = Competition::findOrFail($record);
    }

    protected function getHeaderWidgets(): array
    {
        return [CompetitionStaffTable::class, CompetitionPlayerTable::class];
    }

    public function getWidgetData(): array
    {
        return [
            'competitionId' => $this->competition?->id,
        ];
    }

    public function getTitle(): string|Htmlable
    {
        $competitionName = $this->competition?->name;

        return $competitionName ? "Detail Pendaftaran {$competitionName}" : 'Detail Pendaftaran';
    }
}
