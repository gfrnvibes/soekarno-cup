<?php

namespace App\Filament\Pages\TeamRegistration;

use App\Filament\Pages\RegisterMyTeam;
use App\Filament\Pages\TeamRegistration\CreateRegistration;
use App\Filament\Pages\TeamRegistration\DetailRegistration;
use App\Models\Competition;
use App\Models\Player;
use App\Models\Staff;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Actions\Contracts\HasActions;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use UnitEnum;

class ListRegistration extends Page implements HasTable, HasActions, HasForms
{
    use InteractsWithTable;
    use InteractsWithActions;
    use InteractsWithForms;

    protected string $view = 'filament.pages.team-registration.list-registration';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSquaresPlus;
    protected static string|BackedEnum|null $activeNavigationIcon = Heroicon::SquaresPlus;
    protected static ?string $navigationLabel = 'Daftar Kompetisi';
    protected static bool $shouldRegisterNavigation = true;
    // protected static string|UnitEnum|null $navigationGroup = 'Pendafataran Kompetisi';
    public $competitions;
    public $registrations;
    public bool $teamVerified = false;

    public function table(Table $table): Table
    {
        return $table
            ->recordUrl(
                fn(Model $record): string => DetailRegistration::getUrl([
                    'record' => $record->id, 
                ]),
            )
            ->emptyStateHeading('Belum ada kompetisi yang terdaftar')
            ->emptyStateDescription('Jika anda sudah mendaftar di kompetisi, maka kompetisinya akan muncul di sini.')
            ->query(auth()->user()->team ? auth()->user()->team->competitions()->getQuery() : Competition::whereRaw('1 = 0'))
            ->columns([
                TextColumn::make('name')->label('Kompetisi')->searchable(),

                TextColumn::make('season_year')->label('Musim'),

                TextColumn::make('level')->label('Tingkat')->badge()->color('primary'),

                TextColumn::make('is_active')
                    ->label('Status Kompetisi')
                    ->badge()
                    ->formatStateUsing(fn($state) => $state ? 'Aktif' : 'Tidak Aktif')
                    ->colors([
                        'success' => true,
                        'gray' => false,
                    ])
                    ->icon(fn($state) => $state ? 'heroicon-s-signal' : 'heroicon-s-minus-circle'),

                TextColumn::make('is_approved')
                    ->label('Status Persetujuan')
                    ->badge()
                    ->formatStateUsing(fn($state) => $state ? 'Disetujui' : 'Menunggu Persetujuan')
                    ->color(
                        fn(string $state): string => match ($state) {
                            '0' => 'gray',
                            '1' => 'success',
                        },
                    )
                    ->icon(
                        fn(string $state): string => match ($state) {
                            '0' => 'heroicon-s-exclamation-triangle',
                            '1' => 'heroicon-s-check-circle',
                        },
                    ),
            ]);
    }

    public function mount()
    {
        $this->competitions = Competition::with('phases')->latest()->get();

        $user = Auth::user();

        if ($user->team) {
            $this->registrations = $user->team->competitions()->withPivot('is_approved')->get();
        } else {
            $this->registrations = collect();
        }

        $this->teamVerified = $this->checkTeamVerified();
    }

    protected function checkTeamVerified(): bool
    {
        $user = Auth::user();
        if (!$user || !$user->team) {
            return false;
        }

        $team = $user->team;

        if (!$team->is_verified) {
            return false;
        }

        $staffUnverified = Staff::where('team_id', $team->id)->where('is_verified', false)->exists();

        $playerUnverified = Player::where('team_id', $team->id)->where('is_verified', false)->exists();

        return !$staffUnverified && !$playerUnverified;
    }

    public function registerAction(): Action
    {
        return Action::make('register')
            ->label('Daftar Sekarang')
            ->color('success')
            ->url(function (array $arguments) {
                $competitionId = $arguments['competition'];
                return CreateRegistration::getUrl(['competition' => $competitionId]);
            });
    }

    public static function canAccess(): bool
    {
        return auth()->user()->hasRole('user');
    }

    public function getTitle(): string|Htmlable
    {
        return __('Pendaftaran Kompetisi');
    }
}
