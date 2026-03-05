<?php

namespace App\Filament\Pages;

use App\Models\Competition;
use App\Models\Player;
use App\Models\Staff;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Actions\Contracts\HasActions;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Facades\Auth;

class MyRegistrationCompetition extends Page implements HasTable, HasActions, HasForms
{
    use InteractsWithTable;
    use InteractsWithActions;
    use InteractsWithForms;
    
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSquaresPlus;
    protected static string|BackedEnum|null $activeNavigationIcon = Heroicon::SquaresPlus;
    protected static ?string $navigationLabel = 'Pendaftaran Kompetisi Saya';

    public $competitions;
    public $registrations;
    public bool $teamVerified = false;
    protected string $view = 'filament.pages.my-registration-competition';

        public function table(Table $table): Table
    {
        return $table
            ->emptyStateHeading('Belum ada kompetisi yang terdaftar')
            ->emptyStateDescription('Jika anda sudah mendaftar di kompetisi, maka kompetisinya akan muncul di sini.')
            ->query(
                auth()->user()
                    ->team
                    ->competitions()
                    ->getQuery()
            )
            ->columns([
                TextColumn::make('name')
                    ->label('Kompetisi')
                    ->searchable(),

                    TextColumn::make('season_year')
                    ->label('Musim'),

                    TextColumn::make('level')
                        ->label('Tingkat')
                        ->badge()
                        ->color('primary'),

                TextColumn::make('is_active')
                    ->label('Status Kompetisi')
                    ->badge()
                    ->formatStateUsing(fn ($state) => $state ? 'Aktif' : 'Tidak Aktif')
                    ->colors([
                        'success' => true,
                        'gray' => false,
                    ])
                    ->icon(fn ($state) => $state ? 'heroicon-s-signal' : 'heroicon-s-minus-circle'),

                TextColumn::make('is_approved')
                    ->label('Status Persetujuan')
                    ->badge()
                    ->formatStateUsing(fn ($state) => $state ? 'Disetujui' : 'Menunggu Persetujuan')
                    ->color(fn (string $state): string => match ($state) {
                        '0' => 'gray',
                        '1' => 'success',
                    })
                    ->icon(fn (string $state): string => match ($state) {
                        '0' => 'heroicon-s-exclamation-triangle',
                        '1' => 'heroicon-s-check-circle',
                    }),
            ]);
    }

    public function mount()
    {
        $this->competitions = Competition::latest()->get();

        $this->registrations = Auth::user()
            ->team
            ->competitions()
            ->withPivot('is_approved')
            ->get();

        $this->teamVerified = $this->checkTeamVerified();
    }

    protected function checkTeamVerified(): bool
    {
        $user = Auth::user();
        if (! $user || ! $user->team) {
            return false;
        }

        $team = $user->team;

        if (! $team->is_verified) {
            return false;
        }

        $staffUnverified = Staff::where('team_id', $team->id)
            ->where('is_verified', false)
            ->exists();

        $playerUnverified = Player::where('team_id', $team->id)
            ->where('is_verified', false)
            ->exists();

        return ! $staffUnverified && ! $playerUnverified;
    }

        public function registerAction(): Action
        {
            return Action::make('register')
                ->label('Daftar Sekarang')
                ->modalHeading('Konfirmasi Pendaftaran')
                ->modalDescription('Apakah Anda yakin ingin mendaftar di kompetisi ini?')
                ->modalSubmitActionLabel('Ya, Daftar')
                ->color('success')
                // Menambahkan Form di dalam Modal (Syarat & Ketentuan)
                ->form([
                    Checkbox::make('terms')
                        ->label('Saya menyetujui syarat dan ketentuan yang berlaku dalam kompetisi ini.')
                        ->required()
                ])
                ->action(function (array $arguments) {
                    $competitionId = $arguments['competition'];
                    
            $team = Auth::user()->team;

            $team->competitions()->syncWithoutDetaching([
                $competitionId => ['is_approved' => false]
            ]);

            Notification::make()
                ->title('Berhasil Mendaftar')
                ->success()
                ->send();
            });
    }

    public static function canAccess(): bool
    {
        return auth()->user()->hasRole('akun_tim');
    }

    public function getTitle(): string | Htmlable
    {
        return __('Pendaftaran Kompetisi');
    }
}
