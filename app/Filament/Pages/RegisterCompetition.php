<?php

namespace App\Filament\Pages;

use App\Models\Competition;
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
use Illuminate\Support\Facades\Auth;

class RegisterCompetition extends Page implements HasTable, HasActions, HasForms
{
    use InteractsWithTable;
    use InteractsWithActions;
    use InteractsWithForms;
    
    protected string $view = 'filament.pages.register-competition';
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSquaresPlus;
    protected static string|BackedEnum|null $activeNavigationIcon = Heroicon::SquaresPlus;
    protected static ?string $navigationLabel = 'Pendaftaran Kompetisi';

    public $competitions;
    public $registrations;

    public function table(Table $table): Table
    {
        return $table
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
                        ->label('Level')
                        ->badge()
                        ->color('primary'),

                TextColumn::make('is_active')
                    ->label('Status Kompetisi')
                    ->badge()
                    ->formatStateUsing(fn ($state) => $state ? 'Sedang Berlangsung' : 'Selesai / Tutup')
                    ->colors([
                        'success' => true,
                        'danger' => false,
                    ]),

                TextColumn::make('is_approved')
                    ->label('Status Persetujuan')
                    ->badge()
                    ->formatStateUsing(fn ($state) => $state ? 'Disetujui' : 'Pending')
                    ->colors([
                        'success' => true,
                        'warning' => false,
                    ]),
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
}
