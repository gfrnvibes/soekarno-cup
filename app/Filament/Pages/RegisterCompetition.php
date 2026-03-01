<?php

namespace App\Filament\Pages;

use App\Models\Competition;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class RegisterCompetition extends Page implements HasTable 
{
    use InteractsWithTable;
    protected string $view = 'filament.pages.register-competition';
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTrophy;
    protected static string|BackedEnum|null $activeNavigationIcon = Heroicon::Trophy;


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

    public function register($competitionId)
    {
        $team = Auth::user()->team;

        $team->competitions()->syncWithoutDetaching([
            $competitionId => ['is_approved' => false]
        ]);

        $this->dispatch('notify', type: 'success', message: 'Berhasil daftar!');
    }     
}
