<?php

namespace App\Livewire;

use App\Models\CompetitionStaff;
use App\Models\Staff;
use Filament\Actions\Action;
use Filament\Actions\ViewAction;
use Filament\Infolists\Components\SpatieMediaLibraryImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Fieldset;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class CompetitionStaffTable extends TableWidget
{
    protected int|string|array $columnSpan = 'full';

    public ?int $competitionId = null;

    public function table(Table $table): Table
    {
        return $table
            ->paginated(false)
            ->heading('Official Terdaftar')
            ->query(function () {
                return Staff::query()
                    ->select('staff.*', 'competition_staff.is_approved as pivot_approved') 
                    ->join('competition_staff', 'staff.id', '=', 'competition_staff.staff_id')
                    ->where('competition_staff.competition_id', $this->competitionId);
            })
            ->columns([
                SpatieMediaLibraryImageColumn::make('foto')
                    ->collection('foto')
                    ->imageGallery(),                
                TextColumn::make('name')
                    ->label('Nama Staff')
                    ->weight(FontWeight::SemiBold), 
                TextColumn::make('position')
                    ->label('Jabatan'),
                IconColumn::make('pivot_approved') // Sesuaikan dengan alias di query
                    ->label('Verifikasi')
                    ->alignCenter()
                    ->boolean()
                    ->tooltip(fn ($record) => $record->pivot_approved ? 'Diverifikasi' : 'Belum Diverifikasi'),             
                ])
                ->recordActions([
                Action::make('Setujui')
                    ->action(function (Staff $record) {
                        $pivotRecord = CompetitionStaff::where('competition_id', $this->competitionId)
                            ->where('staff_id', $record->id)
                            ->first();

                        if ($pivotRecord) {
                            $pivotRecord->update([
                                'is_approved' => true
                            ]);
                        }
                    })
                    ->icon('heroicon-s-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Konfirmasi Persetujuan')
                    ->modalDescription('Apakah kamu yakin akan menyetujui pemain ini?')
                    ->modalSubmitActionLabel('Ya, Saya yakin')
                    ->hidden(function (Staff $record): bool {
                        $pivotRecord = CompetitionStaff::where('competition_id', $this->competitionId)
                            ->where('staff_id', $record->id)
                            ->first();
                            
                        return $pivotRecord?->is_approved ?? false;
                    })
                    ->visible(fn (Staff $record): bool => 
                            auth()->user()->hasRole('admin')
                        ),
                    ViewAction::make()
                        ->infolist([
                                Fieldset::make('Identitas Diri')
                                ->columnSpanFull()
                                ->inlineLabel()
                                ->schema([
                                    TextEntry::make('name')
                                        ->label('Nama Lengkap'),
                                        TextEntry::make('is_verified')
                                            ->label('Status Verifikasi')
                                            ->badge()
                                            ->formatStateUsing(fn (bool $state): string => $state ? 'Terverifikasi' : 'Belum Verifikasi')
                                            ->color(fn (bool $state): string => $state ? 'success' : 'danger'),
                                    TextEntry::make('position')
                                        ->label('Jabatan')
                                        ->badge()
                                        ->color('info'),
                                    TextEntry::make('created_at')
                                        ->label('Dibuat pada')
                                        ->dateTime('l, d/m/y, H:i')
                                        ->placeholder('-'),
                                    TextEntry::make('team.name')
                                        ->label('Tim')
                                        ->badge(),
                                    TextEntry::make('updated_at')
                                        ->label('Diubah pada')
                                        ->dateTime('l, d/m/y, H:i')
                                        ->placeholder('-'),
                                ]),
                            
                            Fieldset::make('Berkas Pendukung')
                                    ->columns([
                                        'default' => 1,
                                        'md' => 3,
                                        'xl' => 3,
                                    ])
                                ->schema([
                                            SpatieMediaLibraryImageEntry::make('foto')
                                                ->label('Foto Staff')
                                                ->collection('foto')
                                                ->imageGallery()
                                                ->grow(false),
                                            SpatieMediaLibraryImageEntry::make('kartu_identitas')
                                                ->label('KTP/SIM/Kartu Pelajar')
                                                ->collection('kartu_identitas')
                                                ->imageGallery()
                                                ->grow(false),
                                            SpatieMediaLibraryImageEntry::make('ijazah')
                                                ->label('Ijazah Terakhir')
                                                ->collection('ijazah')
                                                ->imageGallery()
                                                ->grow(false),
                                            SpatieMediaLibraryImageEntry::make('kk')
                                                ->label('Kartu Keluarga')
                                                ->collection('kk')
                                                ->imageGallery()
                                                ->grow(false),
                                            SpatieMediaLibraryImageEntry::make('akta_kelahiran')
                                                ->label('Akta Kelahiran')
                                                ->collection('akta_kelahiran')
                                                ->imageGallery()
                                                ->grow(false),
                                ])->columnSpanFull()
                            ]),
                ]);
    }
}
