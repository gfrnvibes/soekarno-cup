<?php

namespace App\Filament\Pages;

use App\Filament\Pages\TeamRegistration\DetailRegistration;
use App\Models\Competition;
use App\Models\CompetitionTeam;
use App\Models\Player;
use App\Models\Staff;
use App\Models\Team;
use BackedEnum;
use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Actions\Contracts\HasActions;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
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
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use UnitEnum;

class RegisterCompetition extends Page implements HasTable, HasActions, HasForms
{
    use InteractsWithTable;
    use InteractsWithActions;
    use InteractsWithForms;
    
    protected string $view = 'filament.pages.register-competition';
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSquaresPlus;
    protected static string|BackedEnum|null $activeNavigationIcon = Heroicon::SquaresPlus;
    protected static ?string $navigationLabel = 'Pendaftaran Kompetisi';
    protected static ?string $slug = 'competition-registration-team';
    protected static ?int $navigationSort = 1;
    protected static string|UnitEnum|null $navigationGroup = 'Kelola Kompetisi';

    public function table(Table $table): Table
    {
        return $table
            ->recordUrl(
                fn(Model $record): string => DetailRegistration::getUrl([
                    'record' => $record->id, 
                ]),
            )
            ->emptyStateHeading('Belum ada Tim Mendaftar')
            ->emptyStateDescription('akan muncul di sini.')
            ->query(CompetitionTeam::query())
            ->columns([

                TextColumn::make('team.name')
                    ->label('Nama Tim')
                    ->searchable(),
                
                TextColumn::make('competition.name')
                    ->label('Nama Kompetisi')
                    ->searchable(),

                TextColumn::make('competition.season_year')
                    ->label('Musim'),

                TextColumn::make('competition.level')
                    ->label('Tingkat')
                    ->badge()
                    ->color('primary'),

                // TextColumn::make('competition.is_active')
                //     ->label('Status Kompetisi')
                //     ->badge()
                //     ->formatStateUsing(fn ($state) => $state ? 'Sedang Berlangsung' : 'Selesai / Tutup')
                //     ->colors([
                //         'success' => true,
                //         'danger' => false,
                //     ])                    
                //     ->icon(fn (?string $state): string => match ($state) {
                //         '1' => 'heroicon-s-signal',
                //         default => 'heroicon-s-minus-circle', 
                //     })
                //     ,

                TextColumn::make('is_approved')
                    ->label('Status Persetujuan')
                    ->badge()
                    ->formatStateUsing(fn ($state) => $state ? 'Disetujui' : 'Menunggu Persetujuan')
                    ->color(fn (string $state): string => match ($state) {
                        '0' => 'gray',
                        '1' => 'success',
                    })
                    ->icon(fn (?string $state): string => match ($state) {
                        '1' => 'heroicon-s-check-circle',
                        default => 'heroicon-s-x-circle', 
                    })
                    ,
            ])
            ->recordActions([
                Action::make('Setujui')
                    ->action(function (CompetitionTeam $record) {
                        $record->is_approved = true;
                        $record->save();
                    })
                    ->icon('heroicon-s-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Konfirmasi Persetujuan')
                    ->modalDescription('Apakah kamu yakin akan menyetujui Tim ini? Setelah disetujui tidak dapat diubah lagi.')
                    ->modalSubmitActionLabel('Ya, Saya yakin')
                    ->hidden(fn (CompetitionTeam $record): bool => $record->is_approved),
                // Action::make('Tolak')
                //     ->action(function (CompetitionTeam $record) {
                //         $record->is_approved = false;
                //         $record->save();
                //     })
                //     ->icon('heroicon-s-x-circle')
                //     ->color('danger')
                //     ->requiresConfirmation()
                //     ->modalHeading('Konfirmasi Penolakan')
                //     ->modalDescription('Apakah kamu yakin akan menolak Tim ini?')
                //     ->modalSubmitActionLabel('Ya, Saya yakin')
                //     ->visible(fn (CompetitionTeam $record): bool => $record->is_approved),
                Action::make('pdf')
                    ->label('Unduh Surat Keputusan')
                    ->color('success')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->visible(function ($record): bool {
                        $team = $record instanceof Team ? $record : $record->team;

                        if (!$team || !$team->is_verified) {
                            return false;
                        }

                        $hasStaff = $team->staffs()->exists();
                        $hasPlayers = $team->players()->exists();

                        if (!$hasStaff || !$hasPlayers) {
                            return false;
                        }

                        $hasUnverifiedStaff = $team->staffs()
                            ->where('is_verified', false)
                            ->exists();

                        $hasUnverifiedPlayer = $team->players()
                            ->where('is_verified', false)
                            ->exists();

                        $isApprovedInCompetition = $record->is_approved; 

                        return !$hasUnverifiedStaff && !$hasUnverifiedPlayer && $isApprovedInCompetition;
                    })
                    ->action(function ($record) {
                        $team = $record instanceof Team ? $record : $record->team;
                        
                        $pdf = Pdf::loadView('template-surat', ['record' => $team]);
                        
                        return response()->streamDownload(function () use ($pdf) {
                            echo $pdf->output();
                        }, "surat-{$team->id}.pdf");
                    }),
                ActionGroup::make([
                     DeleteAction::make()
                ])
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function canAccess(): bool
    {
        return auth()->user()->hasRole('admin');
    }

    public function getTitle(): string | Htmlable
    {
        return __('Pendaftaran Kompetisi');
    }

    public static function getNavigationBadge(): ?string
    {
        return CompetitionTeam::where('is_approved', false)->count();
    }

    public static function getNavigationBadgeTooltip(): ?string
    {
        return 'Jumlah yang belum disetujui';
    }
}
