<?php

namespace App\Livewire;

use App\Filament\Resources\Staff\StaffResource;
use App\Models\Staff;
use Filament\Actions\Action;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Infolists\Components\SpatieMediaLibraryImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Fieldset;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class CompetitionStaffTable extends TableWidget
{
    public ?int $competitionId = null;

    public function table(Table $table): Table
    {
        return $table
            ->paginated(false)
            ->heading('Staff Terdaftar')
            ->query(function () {
                return Staff::query()->whereHas('competitions', fn($q) => $q->where('competitions.id', $this->competitionId));
            })
            ->columns([
                TextColumn::make('name')
                    ->label('Nama Staff')
                    ->weight(FontWeight::SemiBold), 
                TextColumn::make('position')
                    ->label('Jabatan')
            ])
                ->recordActions([
                    Action::make('verify')
                        ->label('Verifikasi')
                        ->icon('heroicon-m-check-badge')
                        ->color('success')
                        ->visible(fn () => auth()->user()->hasRole('admin')) // Sesuaikan logic role
                        ->form([
                            Toggle::make('is_approved')
                                ->label('Setujui Pemain')
                                ->default(fn ($record) => $record->pivot->is_approved),
                            TextInput::make('note')
                                ->label('Catatan/Alasan')
                                ->default(fn ($record) => $record->pivot->note),
                        ])
                        ->action(function ($record, array $data) {
                            // Update data ke tabel pivot
                            $record->competitions()->updateExistingPivot($this->competitionId, [
                                'is_approved' => $data['is_approved'],
                                'note' => $data['note'],
                            ]);
                        }),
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
