<?php

namespace App\Filament\Pages;

use AlperenErsoy\FilamentExport\Actions\FilamentExportHeaderAction;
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
use Filament\Tables\Table;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Maatwebsite\Excel\Facades\Excel;
use Spatie\SimpleExcel\SimpleExcelWriter;
use Symfony\Component\HttpFoundation\StreamedResponse;
use UnitEnum;

class Laporan extends Page implements HasForms, HasTable, HasActions
{
    use InteractsWithTable;
    use InteractsWithForms;
    use InteractsWithActions;

    protected string $view = 'filament.pages.laporan';
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;
    protected static string|BackedEnum|null $activeNavigationIcon = Heroicon::ClipboardDocumentList;
    protected static ?string $title = 'Laporan';
    protected static ?string $navigationLabel = 'Laporan';

    public function table(Table $table): Table
    {
        return $table
            ->heading('Daftar Tim - Soekarno Cup 2026')
            ->query(Team::query())
            ->modifyQueryUsing(function (Builder $query) {
                    $user = auth()->user();
                    
                    if (!$user->hasRole('admin')) {
                        $query->where('user_id', $user->id);
                    }
                })
            ->columns([
                ColumnGroup::make('Daftar Tim', [
                    TextColumn::make('name')
                        ->label('Nama Tim')
                        ->searchable(),
                    TextColumn::make('asal_daerah')
                        ->label('Asal Daerah')
                        ->searchable(),
                    TextColumn::make('user.name')
                        ->label('Penanggung Jawab')
                        ->badge()
                        ->searchable(),
                ]),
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
                        ->searchable(),
                    TextColumn::make('players.back_number')
                        ->label('No. Punggung Pemain')
                        ->bulleted()
                        ->searchable(),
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
            ]);
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('downloadPdf')
                ->label('Download PDF')
                ->color('danger')
                ->icon('heroicon-o-arrow-down-tray')
                ->action(function () {
                    // Mengambil data team beserta relasinya agar efisien (Eager Loading)
                    $teams = Team::with(['staffs', 'players', 'user'])->get();

                    // Generate PDF dari view yang sudah Anda buat
                    $pdf = Pdf::loadView('exports.laporan-pdf', [
                        'teams' => $teams,
                    ])->setPaper('a4', 'landscape'); // Landscape biasanya lebih cocok untuk tabel lebar

                    // Download file
                    return response()->streamDownload(function () use ($pdf) {
                        echo $pdf->stream();
                    }, 'laporan-tim-' . now()->format('Y-m-d') . '.pdf');
                }),
            Action::make('exportExcel')
                ->label('Export Excel')
                ->color('success')
                ->icon('heroicon-o-table-cells')
                ->action(function () {
                    $teams = Team::with(['staffs','players','user'])->get();

                    return Excel::download(
                        new TeamsExport($teams),
                        'data-tim.xlsx'
                    );
                })
        ];
    }

    // public static function canAccess(): bool
    // {
    //     return auth()->user()->hasRole('admin');
    // }
}