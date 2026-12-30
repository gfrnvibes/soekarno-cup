<?php

namespace App\Filament\Pages\TeamRegistration;

use App\Filament\Pages\TeamRegistration\DetailRegistration;
use App\Models\Competition;
use App\Models\Player;
use App\Models\Staff;
use Filament\Actions\Action;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Callout;
use Filament\Schemas\Components\Section;
use Filament\Support\Enums\GridDirection;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CreateRegistration extends Page implements HasForms
{
    use InteractsWithForms;
    protected string $view = 'filament.pages.team-registration.create-registration';
    protected static bool $shouldRegisterNavigation = false;
    public ?Competition $competition = null;
    public ?array $staffs = [];
    public ?array $players = [];

    public function mount(): void
    {
        $competitionId = request()->query('competition');
        
        if (!$competitionId) {
            Notification::make()
                ->title('Error')
                ->body('Kompetisi tidak ditemukan.')
                ->danger()
                ->send();
            redirect(ListRegistration::getUrl());
            return;
        }
        
        $this->competition = Competition::find($competitionId);
        
        if (!$this->competition || !$this->competition->id) {
            Notification::make()
                ->title('Error')
                ->body('Kompetisi tidak ditemukan.')
                ->danger()
                ->send();
            redirect(ListRegistration::getUrl());
        }

        $alreadyRegistered = Auth::user()->team?->competitions()
            ->where('competition_id', $this->competition->id)
            ->exists();
        
        if ($alreadyRegistered) {
            Notification::make()
                ->title('Error')
                ->body('Tim Anda sudah terdaftar di kompetisi ini.')
                ->danger()
                ->send();
            redirect(ListRegistration::getUrl());
        }
    }

    protected function getOngoingOtherCompetitionIds(): array
    {
        return Competition::query()
            ->when($this->competition?->id, fn ($q, $id) => $q->where('id', '!=', $id))
            ->where('is_active', true)
            ->whereDate('end_date', '>=', now()->toDateString())
            ->pluck('id')
            ->all();
    }

    protected function getLockedStaffIds(): array
    {
        $team = Auth::user()->team;
        $ongoingIds = $this->getOngoingOtherCompetitionIds();

        if (! $team || empty($ongoingIds)) {
            return [];
        }

        $teamStaffIds = $team->staffs()->pluck('id');

        return DB::table('competition_staff')
            ->whereIn('competition_id', $ongoingIds)
            ->whereIn('staff_id', $teamStaffIds)
            ->pluck('staff_id')
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values()
            ->all();
    }

    protected function getLockedPlayerIds(): array
    {
        $team = Auth::user()->team;
        $ongoingIds = $this->getOngoingOtherCompetitionIds();

        if (! $team || empty($ongoingIds)) {
            return [];
        }

        $teamPlayerIds = $team->players()->pluck('id');

        return DB::table('competition_player')
            ->whereIn('competition_id', $ongoingIds)
            ->whereIn('player_id', $teamPlayerIds)
            ->pluck('player_id')
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values()
            ->all();
    }

    protected function getFormSchema(): array
    {
        $team = Auth::user()->team;
        $lockedStaffIds = $this->getLockedStaffIds();
        $lockedPlayerIds = $this->getLockedPlayerIds();

        $playersData = $team?->players()->with('position')->get() ?? collect();

        return [
            Section::make('Data Tim yang Akan Didaftarkan')
                ->description('Pilih Official dan Pemain yang akan didaftarkan dalam kompetisi ini')
                ->schema([
                    CheckboxList::make('staffs')
                        ->label('Pilih Official')
                        ->hintIcon('heroicon-m-information-circle', tooltip: 'Jika terdapat Checkbox yang tidak dapat diklik, itu berarti Official sudah terdaftar pada kompetisi lain yang masih berlangsung.')
                        ->options(
                            $team?->staffs()
                                ->pluck('name', 'id')
                                ->toArray() ?? []
                        )
                        ->descriptions(
                            $team?->staffs()->pluck('position', 'id')->toArray() ?? []
                        )
                        ->disableOptionWhen(fn ($value): bool => in_array((int) $value, $lockedStaffIds, true))
                        ->bulkToggleable()
                        ->dehydrated(true)
                        ->columns(3)
                        ->gridDirection(GridDirection::Row),

                    CheckboxList::make('players')
                        ->label('Pilih Pemain')
                        ->hintIcon('heroicon-m-information-circle', tooltip: 'Jika terdapat Checkbox yang tidak dapat diklik, itu berarti Pemain sudah terdaftar pada kompetisi lain yang masih berlangsung.')
                        ->options(
                            $playersData->mapWithKeys(fn ($player) => [
                                $player->id => "{$player->name}",
                            ])->toArray()
                        )
                        ->descriptions(
                            $playersData->mapWithKeys(function ($player) {
                                $code = $player->position?->code ?? 'N/A';

                                return [
                                    $player->id => "{$player->back_number} | {$code}",
                                ];
                            })->toArray()
                        )
                        ->disableOptionWhen(fn ($value): bool => in_array((int) $value, $lockedPlayerIds, true))
                        ->bulkToggleable()
                        ->dehydrated(true)
                        ->columns(3)
                        ->gridDirection(GridDirection::Row),

                    Callout::make('Informasi!')
                        ->description('Jika terdapat Checkbox yang tidak dapat diklik, itu berarti Official dan atau Pemain sudah terdaftar pada kompetisi lain yang masih berlangsung.')
                        ->info(),
                ]),
        ];
    }

public function registerAction(): Action
{
    return Action::make('register')
        ->label('Daftar Sekarang')
        ->color('success')
        ->hidden(fn () => Auth::user()->team?->competitions()->where('competition_id', $this->competition->id)->exists())
        ->before(function (Action $action) {
            $lockedStaffIds = $this->getLockedStaffIds();
            $lockedPlayerIds = $this->getLockedPlayerIds();

            $selectedStaffs = array_values(array_diff(array_map('intval', $this->staffs ?? []), $lockedStaffIds));
            $selectedPlayers = array_values(array_diff(array_map('intval', $this->players ?? []), $lockedPlayerIds));

            if (empty($selectedStaffs) || empty($selectedPlayers)) {
                Notification::make()
                    ->title('Data Belum Lengkap')
                    ->body('Pilih minimal satu official dan satu pemain yang tidak sedang terdaftar pada kompetisi lain yang masih berlangsung.')
                    ->warning()
                    ->send();

                $action->halt();
            }
        })
        ->requiresConfirmation()
        ->modalHeading('Konfirmasi Pendaftaran')
        ->form([
            Checkbox::make('agreement')
                ->label('Saya menyetujui syarat dan ketentuan.')
                ->required()
        ])
        ->action(fn () => $this->submit());
}

public function submit()
{
    $team = Auth::user()->team;
    $lockedStaffIds = $this->getLockedStaffIds();
    $lockedPlayerIds = $this->getLockedPlayerIds();

    $staffs = array_values(array_diff(array_map('intval', $this->staffs ?? []), $lockedStaffIds));
    $players = array_values(array_diff(array_map('intval', $this->players ?? []), $lockedPlayerIds));

    if (empty($staffs) || empty($players)) {
        Notification::make()
            ->title('Pendaftaran Ditolak')
            ->body('Minimal satu official dan satu pemain yang valid (tidak terdaftar di kompetisi lain yang masih berlangsung) wajib dipilih.')
            ->danger()
            ->send();

        return;
    }

    try {
        // 1. Daftarkan Tim ke Kompetisi
        $team->competitions()->syncWithoutDetaching([
            $this->competition->id => ['is_approved' => false]
        ]);

        // 2. Hubungkan Staff dan Player yang valid ke Kompetisi ini
        $this->competition->staffs()->syncWithoutDetaching($staffs);
        $this->competition->players()->syncWithoutDetaching($players);

        Notification::make()
            ->title('Berhasil Mendaftar')
            ->success()
            ->send();

        return redirect()->to(DetailRegistration::getUrl(['record' => $this->competition->id]));

    } catch (\Exception $e) {
        Notification::make()
            ->title('Error')
            ->body('Terjadi kesalahan: ' . $e->getMessage())
            ->danger()
            ->send();
    }
}

    public function getTitle(): string | Htmlable
    {
        $competitionName = $this->competition?->name ?? 'Kompetisi';

        return "Daftar Tim ke {$competitionName}";
    }

    public static function canAccess(): bool
    {
        return auth()->user()->hasRole('user');
    }
}
