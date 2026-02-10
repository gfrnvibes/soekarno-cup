<?php

namespace App\Filament\Resources\Players\Schemas;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\SpatieMediaLibraryImageEntry;

class PlayerInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Identitas Pemain & Tim')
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
                        TextEntry::make('back_number')
                            ->label('Nomor Punggung')
                            ->badge()
                            ->numeric(),
                        TextEntry::make('is_verified')
                            ->label('Status Verifikasi')
                            ->badge()
                            ->formatStateUsing(fn (bool $state): string => $state ? 'Terverifikasi' : 'Belum Verifikasi')
                            ->color(fn (bool $state): string => $state ? 'success' : 'danger'),
                    ])->columns(2), // Membuat inputan tampil 2 kolom

                Section::make('Berkas')
                    ->description('Lampiran foto resmi dan dokumen pemain.')
                    ->schema([
                        Grid::make(2)->schema([
                            SpatieMediaLibraryImageEntry::make('foto')
                                ->label('Foto Pemain')
                                ->collection('foto')
                                ->imageGallery()
                                ->grow(false),
                            SpatieMediaLibraryImageEntry::make('dokumen')
                                ->label('Dokumen Pemain')
                                ->collection('dokumen')
                                ->imageGallery()
                                ->grow(false),
                        ])
                    ]),

                Section::make('Metadata')
                    ->description('Informasi waktu pencatatan data.')
                    ->schema([
                        TextEntry::make('created_at')
                            ->label('Tanggal Pembuatan')
                            ->dateTime()
                            ->placeholder('-'),
                        TextEntry::make('updated_at')
                            ->label('Terakhir Diubah')
                            ->dateTime()
                            ->placeholder('-'),
                    ])->columns(2),
            ]);
    }
}
