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
use Filament\Tables\Columns\ColumnGroup;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Contracts\Database\Eloquent\Builder;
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

    public function table(Table $table): Table
    {
        return $table
            ->query(Team::query())
            ->modifyQueryUsing(function (Builder $query) {
                $user = auth()->user();
                
                if (!$user->hasRole('admin')) {
                    $query->where('user_id', $user->id);
                }
            })
            ->columns([
                TextColumn::make('team_info')
                    ->label('Tim')
                    ->state(fn ($record) => $record)
                    ->formatStateUsing(function ($record) {
                        return "
                            <div>
                                <strong>{$record->name}</strong><br>
                                Asal Daerah: {$record->asal_daerah}<br>
                                PJ: {$record->user->name}
                            </div>
                        ";
                    })
                    ->html(),
                ColumnGroup::make('Daftar Staff', [
                    TextColumn::make('staffs.name')
                        ->label('Nama Staff')
                        ->bulleted()
                        ->searchable(),
                    TextColumn::make('staffs.position')
                        ->label(label: 'Jabatan Staff')
                        ->bulleted()
                        ->searchable(),
                ]),
                ColumnGroup::make('Daftar Pemain', [
                    TextColumn::make('players.name')
                        ->label('Nama Pemain')
                        ->bulleted()
                        ->searchable()
                        ->limitList(6)
                        ->expandableLimitedList(),
                    TextColumn::make('players.back_number')
                        ->label('No. Punggung')
                        ->bulleted()
                        ->searchable()
                        ->limitList(6)
                        ->expandableLimitedList(),
                ]),
                ColumnGroup::make('Verifikasi Dokumen', [
                    IconColumn::make('is_verified')
                        ->label('Tim')
                        ->alignCenter()
                        ->boolean(),

                    TextColumn::make('staffs_count')
                        ->label('Staff')
                        ->counts([
                            'staffs' => fn ($query) => $query->where('is_verified', false)
                        ])
                        ->badge()
                        ->color(fn ($state): string => $state > 0 ? 'danger' : 'success')
                        ->tooltip(fn ($state): string => "Ada {$state} staff belum diverifikasi")
                        ->alignCenter(),

                    TextColumn::make('players_count')
                        ->label('Pemain')
                        ->counts([
                            'players' => fn ($query) => $query->where('is_verified', false)
                        ])
                        ->badge()
                        ->color(fn ($state): string => $state > 0 ? 'danger' : 'success')
                        ->tooltip(fn ($state): string => "Ada {$state} pemain belum diverifikasi")
                        ->alignCenter(),
                ]),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->stackedOnMobile()
            ->filters([
                SelectFilter::make('competitions')
                    ->label('Kompetisi yang diikuti')
                    ->relationship('competitions', 'name', function ($query) {
                        // Hanya tampilkan kompetisi yang memiliki tim yang terdaftar
                        $query->whereHas('teams');
                    })
                    ->preload()
                    ->searchable()
                    ->multiple()
                    ->native(false)
                    ->emptyRelationshipOptionLabel('Tidak Mengikuti Kompetisi')
            ])
            ->filtersTriggerAction(
                fn (Action $action) => $action
                    ->button()
                    ->label('Filter'),
            );
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('downloadPdf')
                ->label('Export PDF')
                ->color('danger')
                ->icon('heroicon-o-arrow-down-tray')
                ->action(function () {
                    // Get filtered teams with active filters applied
                    $teams = $this->getFilteredTeamsForExport();

                    $pdf = Pdf::loadView('exports.laporan-pdf', [
                        'teams' => $teams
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
                    // Get filtered teams with active filters applied
                    $teams = $this->getFilteredTeamsForExport();

                    return Excel::download(
                        new TeamsExport($teams),
                        'data-tim.xlsx'
                    );
                })
        ];
    }

    /**
     * Get filtered teams for export with competition filter applied
     */
    protected function getFilteredTeamsForExport()
    {
        try {
            $query = $this->getFilteredTableQuery();
            
            // Get active competition filter
            $competitionFilter = $this->getTableFilterState('competitions');
            $competitionIds = is_array($competitionFilter) ? $competitionFilter : [];
            
            // Apply competition filter to staff and players if active
            if (!empty($competitionIds)) {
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
                    }
                ])->get();
            }
            
            // No competition filter, load all related data
            return $query->with(['user', 'staffs', 'players'])->get();
            
        } catch (\Exception $e) {
            return collect(); // Return empty collection on error
        }
    }
}