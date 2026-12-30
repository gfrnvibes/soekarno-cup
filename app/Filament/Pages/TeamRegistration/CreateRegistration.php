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

    protected function getFormSchema(): array
    {
        $team = Auth::user()->team;

        $registeredStaffIds = Staff::whereIn('id', 
            DB::table('competition_staff')
                ->whereIn('staff_id', $team?->staffs()->pluck('id') ?? [])
                ->pluck('staff_id')
        )->pluck('id')->toArray();
        
        $registeredPlayerIds = Player::whereIn('id',
            DB::table('competition_player')
                ->whereIn('player_id', $team?->players()->pluck('id') ?? [])
                ->pluck('player_id')
        )->pluck('id')->toArray();

        $playersData = $team?->players()->with('position')->get() ?? collect();
        
        return [

            Section::make('Data Tim yang Akan Didaftarkan')
                ->description('Pilih Official dan Pemain yang akan didaftarkan dalam kompetisi ini')
                ->schema([
                    CheckboxList::make('staffs')
                        ->label('Pilih Official')
                        ->options(
                            $team?->staffs()
                                ->pluck('name', 'id')
                                ->toArray() ?? []
                        )
                        ->descriptions(
                                $team?->staffs()->pluck('position', 'id')->toArray() ?? []
                            )
                        ->disableOptionWhen(fn($value) => in_array($value, $registeredStaffIds))
                        ->dehydrated(true)
                        ->columns(3)
                        ->gridDirection(GridDirection::Row),
                    
                    CheckboxList::make('players')
                        ->label('Pilih Pemain')
                        ->options(
                                    $playersData->mapWithKeys(fn ($player) => [
                                        $player->id => "{$player->name}"
                                    ])->toArray()
                                )
                        ->descriptions(
                            $playersData->mapWithKeys(function ($player) {
                                $code = $player->position?->code ?? 'N/A';
                                $posName = $player->position?->name ?? 'Unknown';
                                $backNumber = $player->back_number ?? '0';

                                return [
                                    $player->id => "{$player->back_number} | {$code}"
                                ];
                            })->toArray()
                        )                    
                        ->disableOptionWhen(fn($value) => in_array($value, $registeredPlayerIds))
                        ->dehydrated(true)
                        ->columns(3)
                        ->gridDirection(GridDirection::Row),
                    
                    Callout::make('Informasi!')
                        ->description('Jika terdapat Checkbox yang tidak dapat diklik, itu berarti Official dan atau Pemain sudah terdaftar pada kompetisi lain.')
                        ->info()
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
            // Cegah modal muncul jika data belum lengkap
            if (empty($this->staffs) || empty($this->players)) {
                Notification::make()
                    ->title('Data Belum Lengkap')
                    ->body('Pilih minimal satu staff dan satu player sebelum mendaftar.')
                    ->warning()
                    ->send();

                $action->halt(); // Menghentikan modal agar tidak muncul
            }
        })
        ->requiresConfirmation()
        ->modalHeading('Konfirmasi Pendaftaran')
        ->form([
            Checkbox::make('agreement')
                ->label('Saya menyetujui syarat dan ketentuan.')
                ->required()
        ])
        // Eksekusi redirect yang dikembalikan oleh submit()
        ->action(fn () => $this->submit());
}

public function submit()
{
    $team = Auth::user()->team;
    $staffs = $this->staffs;
    $players = $this->players;

    try {
        // 1. Daftarkan Tim ke Kompetisi
        $team->competitions()->syncWithoutDetaching([
            $this->competition->id => ['is_approved' => false]
        ]);

        // 2. Hubungkan Staff dan Player ke Kompetisi ini
        $this->competition->staffs()->syncWithoutDetaching($staffs);
        $this->competition->players()->syncWithoutDetaching($players);

        Notification::make()
            ->title('Berhasil Mendaftar')
            ->success()
            ->send();

        // 3. Redirect ke DetailRegistration. 
        // Kita mengirimkan ID kompetisi sebagai parameter.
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
