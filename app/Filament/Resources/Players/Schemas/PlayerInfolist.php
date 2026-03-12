<?php

namespace App\Filament\Resources\Players\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\SpatieMediaLibraryImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class PlayerInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Identitas Pemain & Tim')
                    ->inlineLabel()
                    ->description('Informasi dasar mengenai pemain dan tim yang diikuti.')
                    ->schema([
                        TextEntry::make('name')
                            ->label('Nama Pemain'),

                        TextEntry::make('team.name')
                            ->label('Tim')
                            ->badge()
                            ->color('primary'),

                        TextEntry::make('nik')
                            ->label('NIK')
                            ->copyable(),

                        TextEntry::make('competitions.name')
                            ->label('Riwayat Kompetisi')
                            ->placeholder('Tidak ada atau belum terdaftar'),

                        TextEntry::make('asal_daerah')
                            ->label('Asal Daerah')
                            ->state(function ($record) {
                                $regency = $record->regency?->name;
                                $province = $record->province?->name;

                                if (!$regency && !$province) {
                                    return '-';
                                }

                                $regency = str_replace('Kabupaten', 'Kab.', $regency);

                                return Str::title("$regency, $province");
                            }),

                        TextEntry::make('is_verified')
                            ->label('Status Verifikasi')
                            ->badge()
                            ->formatStateUsing(fn (bool $state) => $state ? 'Terverifikasi' : 'Belum Verifikasi')
                            ->color(fn (bool $state) => $state ? 'success' : 'danger'),

                        TextEntry::make('position.code')
                            ->label('Posisi')
                            ->badge()
                            ->color('info'),

                        TextEntry::make('created_at')
                            ->label('Tanggal Dibuat')
                            ->dateTime()
                            ->placeholder('-'),

                        TextEntry::make('back_number')
                            ->label('Nomor Punggung')
                            ->badge()
                            ->numeric(),

                        TextEntry::make('updated_at')
                            ->label('Terakhir Diubah')
                            ->dateTime()
                            ->placeholder('-'),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                Section::make('Berkas')
                    ->description('Lampiran foto resmi dan dokumen pemain.')
                    ->schema([
                        Grid::make(3)->schema([
                            SpatieMediaLibraryImageEntry::make('foto')
                                ->label('Foto Pemain')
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
                        ])
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
