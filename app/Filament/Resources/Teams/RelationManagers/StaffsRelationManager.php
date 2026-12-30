<?php

namespace App\Filament\Resources\Teams\RelationManagers;

use App\Models\Staff;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Alignment;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Model;

class StaffsRelationManager extends RelationManager
{
    protected static string $relationship = 'staffs';

    protected static ?string $title = 'Official';

    protected static string|BackedEnum|null $icon = Heroicon::OutlinedIdentification;

    public static function getBadge(Model $ownerRecord, string $pageClass): ?string
    {
        $count = $ownerRecord->staffs()->count();

        return $count > 0 ? (string) $count : null;
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nama Lengkap')
                    ->required(),
                TextInput::make('position')
                    ->label('Jabatan')
                    ->required(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->columns([
                SpatieMediaLibraryImageColumn::make('foto_formal')
                    ->label('Foto')
                    ->collection('foto_formal')
                    ->circular(),
                TextColumn::make('name')
                    ->label('Nama Official')
                    ->searchable()
                    ->weight('bold'),
                TextColumn::make('position')
                    ->label('Jabatan')
                    ->badge()
                    ->searchable(),
                IconColumn::make('is_verified')
                    ->label('Verifikasi')
                    ->boolean()
                    ->alignCenter()
                    ->tooltip(fn (Staff $record): string => $record->is_verified ? 'Terverifikasi' : 'Belum Diverifikasi'),
                TextColumn::make('verification_notes')
                    ->label('Catatan')
                    ->placeholder('Tidak ada')
                    ->limit(30),
            ])
            ->recordActions([
                Action::make('verify_staff')
                    ->label('Verifikasi')
                    ->icon('heroicon-o-check-circle')
                    ->color('info')
                    ->visible(fn (Staff $record): bool => auth()->user()->hasRole('admin') && ! $record->is_verified)
                    ->modalIcon('heroicon-o-exclamation-triangle')
                    ->modalAlignment(Alignment::Center)
                    ->modalHeading(fn (Staff $record): string => "Verifikasi Official: {$record->name}")
                    ->modalWidth('md')
                    ->form([
                        Select::make('is_verified')
                            ->label('Status')
                            ->options([
                                true => 'Verifikasi (Valid)',
                                false => 'Tolak (Tidak Valid)',
                            ])
                            ->required()
                            ->native(false)
                            ->default(true),
                        Textarea::make('verification_notes')
                            ->label('Catatan / Alasan')
                            ->placeholder('Masukkan alasan jika ditolak...')
                            ->rows(3)
                            ->hintIcon('heroicon-m-information-circle', tooltip: 'Catatan ini akan dikirimkan/dilihat oleh official/tim.')
                            ->columnSpanFull(),
                    ])
                    ->action(function (Staff $record, array $data): void {
                        $record->update([
                            'is_verified' => $data['is_verified'],
                            'verification_notes' => $data['verification_notes'],
                        ]);
                    })
                    ->successNotificationTitle('Status verifikasi official berhasil diperbarui'),
                Action::make('print_id')
                    ->label('ID Card')
                    ->icon('heroicon-o-identification')
                    ->color('danger')
                    ->visible(fn (Staff $record): bool => (bool) $record->is_verified)
                    ->modalHeading(fn (Staff $record): string => "ID Card — {$record->name}")
                    ->modalContent(fn (Staff $record): View => view('filament.actions.staff-id-card', [
                        'record' => $record,
                    ]))
                    ->modalWidth('md')
                    ->modalSubmitAction(false)
                    ->modalFooterActions([]),
                EditAction::make()
                    ->modalWidth('md'),
                DeleteAction::make(),
            ]);
    }
}
