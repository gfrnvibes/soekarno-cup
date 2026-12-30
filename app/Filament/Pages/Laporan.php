<?php

namespace App\Filament\Pages;

use App\Exports\TeamsExport;
use App\Models\Team;
use BackedEnum;
use Barryvdh\DomPDF\Facade\Pdf;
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
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Facades\Excel;

class Laporan extends Page implements HasForms, HasTable, HasActions
{
    use InteractsWithTable;
    use InteractsWithForms;
    use InteractsWithActions;

    protected string $view = 'filament.pages.laporan';
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;
    protected static string|BackedEnum|null $activeNavigationIcon = Heroicon::ClipboardDocumentList;

    protected static ?int $navigationSort = 7;
    protected static ?string $title = 'Laporan';
    protected static ?string $navigationLabel = 'Laporan';

    public function getSummaryStats(): array
    {
        $query = Team::query()->with(['staffs:id,team_id,is_verified', 'players:id,team_id,is_verified']);

        $user = auth()->user();
        if ($user && ! $user->hasRole('admin')) {
            $query->where('user_id', $user->id);
        }

        $teams = $query->get();

        $readyTeams = $teams->filter(function (Team $team): bool {
            return $team->is_verified
                && $team->staffs->isNotEmpty()
                && $team->staffs->every(fn ($s) => $s->is_verified)
                && $team->players->isNotEmpty()
                && $team->players->every(fn ($p) => $p->is_verified);
        })->count();

        $totalStaffs = $teams->sum(fn (Team $t) => $t->staffs->count());
        $verifiedStaffs = $teams->sum(fn (Team $t) => $t->staffs->where('is_verified', true)->count());
        $totalPlayers = $teams->sum(fn (Team $t) => $t->players->count());
        $verifiedPlayers = $teams->sum(fn (Team $t) => $t->players->where('is_verified', true)->count());

        return [
            'total_teams' => $teams->count(),
            'ready_teams' => $readyTeams,
            'pending_teams' => max(0, $teams->count() - $readyTeams),
            'total_staffs' => $totalStaffs,
            'verified_staffs' => $verifiedStaffs,
            'total_players' => $totalPlayers,
            'verified_players' => $verifiedPlayers,
        ];
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Team::query()
                    ->with(['user', 'staffs', 'players.position'])
                    ->withCount([
                        'staffs',
                        'staffs as verified_staffs_count' => fn ($q) => $q->where('is_verified', true),
                        'players',
                        'players as verified_players_count' => fn ($q) => $q->where('is_verified', true),
                    ])
            )
            ->modifyQueryUsing(function (Builder $query) {
                $user = auth()->user();

                if (! $user->hasRole('admin')) {
                    $query->where('user_id', $user->id);
                }
            })
            ->columns([
                TextColumn::make('name')
                    ->label('Tim')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->description(fn (Team $record): string => "{$record->asal_daerah} • PJ: " . ($record->user?->name ?? '-')),

                TextColumn::make('official_progress')
                    ->label('Official')
                    ->state(fn (Team $record): string => "{$record->verified_staffs_count} / {$record->staffs_count}")
                    ->badge()
                    ->color(function (Team $record): string {
                        if ($record->staffs_count === 0) {
                            return 'gray';
                        }

                        return $record->verified_staffs_count === $record->staffs_count ? 'success' : 'warning';
                    })
                    ->tooltip(fn (Team $record): string => ($record->staffs_count - $record->verified_staffs_count) . ' official belum diverifikasi')
                    ->alignCenter(),

                TextColumn::make('player_progress')
                    ->label('Pemain')
                    ->state(fn (Team $record): string => "{$record->verified_players_count} / {$record->players_count}")
                    ->badge()
                    ->color(function (Team $record): string {
                        if ($record->players_count === 0) {
                            return 'gray';
                        }

                        return $record->verified_players_count === $record->players_count ? 'success' : 'warning';
                    })
                    ->tooltip(fn (Team $record): string => ($record->players_count - $record->verified_players_count) . ' pemain belum diverifikasi')
                    ->alignCenter(),

                TextColumn::make('overall_status')
                    ->label('Status Dokumen')
                    ->state(function (Team $record): string {
                        $isReady = $record->is_verified
                            && $record->staffs_count > 0
                            && $record->verified_staffs_count === $record->staffs_count
                            && $record->players_count > 0
                            && $record->verified_players_count === $record->players_count;

                        return $isReady ? 'Lengkap' : ($record->is_verified ? 'Proses' : 'Pending');
                    })
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Lengkap' => 'success',
                        'Proses' => 'warning',
                        default => 'danger',
                    })
                    ->tooltip(function (Team $record): string {
                        $tim = $record->is_verified ? 'Valid' : 'Belum';
                        $staf = "{$record->verified_staffs_count}/{$record->staffs_count}";
                        $pemain = "{$record->verified_players_count}/{$record->players_count}";

                        return "Tim: {$tim} | Official: {$staf} | Pemain: {$pemain}";
                    })
                    ->alignCenter(),

                TextColumn::make('created_at')
                    ->label('Terdaftar')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('competitions')
                    ->label('Kompetisi yang diikuti')
                    ->relationship('competitions', 'name', function ($query) {
                        $query->whereHas('teams');
                    })
                    ->preload()
                    ->searchable()
                    ->multiple()
                    ->native(false)
                    ->emptyRelationshipOptionLabel('Tidak Mengikuti Kompetisi'),

                TernaryFilter::make('is_verified')
                    ->label('Status Verifikasi Tim')
                    ->placeholder('Semua Tim')
                    ->trueLabel('Tim Terverifikasi')
                    ->falseLabel('Belum Diverifikasi')
                    ->native(false),
            ])
            ->filtersTriggerAction(
                fn (Action $action) => $action
                    ->button()
                    ->label('Filter'),
            )
            ->recordActions([
                Action::make('view_roster')
                    ->label('Lihat Roster')
                    ->icon('heroicon-o-users')
                    ->color('gray')
                    ->slideOver()
                    ->modalWidth('2xl')
                    ->modalHeading(fn (Team $record): string => "Roster — {$record->name}")
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('Tutup')
                    ->modalContent(fn (Team $record): View => view('filament.pages.partials.laporan-roster', [
                        'team' => $record->load(['user', 'staffs', 'players.position']),
                    ])),

                Action::make('download_team_pdf')
                    ->label('PDF')
                    ->icon('heroicon-o-document-arrow-down')
                    ->color('danger')
                    ->action(function (Team $record) {
                        $record->load(['user', 'staffs', 'players']);
                        $pdf = Pdf::loadView('exports.laporan-pdf', [
                            'teams' => collect([$record]),
                        ]);

                        return response()->streamDownload(
                            fn () => print($pdf->output()),
                            'laporan-' . str($record->name)->slug() . '.pdf'
                        );
                    }),
            ]);
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('downloadPdf')
                ->label('Export PDF')
                ->color('danger')
                ->icon('heroicon-o-arrow-down-tray')
                ->action(function () {
                    $teams = $this->getFilteredTeamsForExport();

                    $pdf = Pdf::loadView('exports.laporan-pdf', [
                        'teams' => $teams,
                    ]);

                    return response()->streamDownload(
                        fn () => print($pdf->output()),
                        'data-tim.pdf'
                    );
                }),

            Action::make('exportExcel')
                ->label('Export Excel')
                ->color('success')
                ->icon('heroicon-o-table-cells')
                ->action(function () {
                    $teams = $this->getFilteredTeamsForExport();

                    return Excel::download(
                        new TeamsExport($teams),
                        'data-tim.xlsx'
                    );
                }),
        ];
    }

    /**
     * Get filtered teams for export with competition filter applied
     */
    protected function getFilteredTeamsForExport()
    {
        try {
            $query = $this->getFilteredTableQuery();

            $competitionFilter = $this->getTableFilterState('competitions');
            $competitionIds = is_array($competitionFilter) ? $competitionFilter : [];

            if (! empty($competitionIds)) {
                return $query->with([
                    'user',
                    'staffs' => function ($query) use ($competitionIds) {
                        $query->whereHas('competitions', function ($q) use ($competitionIds) {
                            $q->whereIn('competitions.id', $competitionIds);
                        });
                    },
                    'players' => function ($query) use ($competitionIds) {
                        $query->whereHas('competitions', function ($q) use ($competitionIds) {
                            $q->whereIn('competitions.id', $competitionIds);
                        });
                    },
                ])->get();
            }

            return $query->with(['user', 'staffs', 'players'])->get();
        } catch (\Exception $e) {
            return collect();
        }
    }
}
