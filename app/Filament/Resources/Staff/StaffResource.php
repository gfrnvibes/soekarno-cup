<?php

namespace App\Filament\Resources\Staff;

use UnitEnum;
use BackedEnum;
use App\Models\Staff;
use App\Models\Player;
use Filament\Tables\Table;
use Filament\Actions\Action;
use Filament\Schemas\Schema;
use Filament\Actions\BulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Resource;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Tables\Grouping\Group;
use Illuminate\Contracts\View\View;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Auth;
use Filament\Actions\BulkActionGroup;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Support\Enums\Alignment;
use Filament\Actions\DeleteBulkAction;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Section;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Illuminate\Database\Eloquent\Collection;
use App\Filament\Resources\Staff\Pages\ManageStaff;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Infolists\Components\SpatieMediaLibraryImageEntry;

class StaffResource extends Resource
{
    protected static ?string $model = Staff::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUsers;
    protected static string|BackedEnum|null $activeNavigationIcon = Heroicon::Users;
    protected static ?int $navigationSort = 2;
    protected static ?string $navigationLabel = 'Pendaftaran Official Awal';
    protected static string|UnitEnum|null $navigationGroup = 'Kelola Pendaftaran Tim';
    

    public static function form(Schema $schema): Schema
    {
        $user = Auth::user();
        $isAdmin = $user->hasRole('admin');
        $myTeamId = $user->team?->id;

        return $schema
            ->components([
                Section::make('Identitas Diri')
                    ->schema([
                        Grid::make(1)
                            ->schema([
                                Select::make('team_id')
                                    ->label('Tim')
                                    ->relationship('team', 'name')
                                    ->default(fn () => !$isAdmin ? $myTeamId : null)
                                    ->preload()
                                    ->searchable()
                                    ->native(false)
                                    ->disabled(!$isAdmin)
                                    ->dehydrated(true)
                                    ->required(),
                                
                                TextInput::make('name')
                                    ->label('Nama Lengkap')
                                    ->required(),
        
                                TextInput::make('position')
                                    ->label('Jabatan')
                                    ->required(),
        
                                Toggle::make('is_verified')
                                    ->hidden(!$isAdmin)
                                    ->label('Verifikasi')
                                    ->onColor('success')
                                    ->offColor('danger')
                                    ->offIcon(Heroicon::XCircle)
                                    ->onIcon(Heroicon::CheckBadge)
                                    ->required(),
                                    
                            ])->columnSpanFull()
                ]),
                Section::make('Berkas Pendukung')
                    ->columnSpan(1)
                    ->schema([
                        SpatieMediaLibraryFileUpload::make('foto')
                            ->label('Foto')
                            ->maxSize(2048)
                            ->image()
                            ->openable()
                            ->previewable(false)
                            ->collection('foto')
                            ->conversion('preview')
                            ->disk('local')
                            ->conversionsDisk('local'),
                                    
                        SpatieMediaLibraryFileUpload::make('dokumen')
                            ->label('Dokumen (SIM/KTP, KK, Akta)')
                            ->image()
                            ->multiple()
                            ->maxSize(2048)
                            ->maxFiles(3)
                            ->previewable(false)
                            ->openable()
                            ->collection('dokumen')
                            ->conversion('preview')
                            ->disk('local')
                             ->conversionsDisk('local'),
                    ]),
            ]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                SpatieMediaLibraryImageEntry::make('foto')
                    ->label('Foto Staff')
                    ->collection('foto')
                    ->imageGallery()
                    ->grow(false),
                SpatieMediaLibraryImageEntry::make('dokumen')
                    ->label('Dokumen Staff')
                    ->collection('dokumen')
                    ->imageGallery()
                    ->grow(false),
                TextEntry::make('name')
                    ->label('Nama Lengkap'),
                TextEntry::make('team.name')
                    ->label('Tim')
                    ->badge(),
                TextEntry::make('position')
                    ->label('Jabatan')
                    ->badge(),
                TextEntry::make('is_verified')
                    ->label('Status Verifikasi')
                    ->badge()
                    ->formatStateUsing(fn (bool $state): string => $state ? 'Terverifikasi' : 'Belum Verifikasi')
                    ->color(fn (bool $state): string => $state ? 'success' : 'danger'),
                TextEntry::make('created_at')
                    ->label('Dibuat pada')
                    ->dateTime('l, d/m/y, H:i')
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->label('Diubah pada')
                    ->dateTime('l, d/m/y, H:i')
                    ->placeholder('-'),
            ]);
    }

    public static function table(Table $table): Table
    {
        $user = Auth::user();
        $isAdmin = $user->hasRole('admin');

        return $table
            ->defaultPaginationPageOption(25)
            ->defaultGroup('team.name')
            ->groups([
                Group::make('team.name')
                    ->label('Nama Tim'),
                Group::make('is_verified')
                    ->label('Status Verifikasi'),
            ])
            ->modifyQueryUsing(function (Builder $query) {
                $user = auth()->user();
                if (!$user->hasRole('admin')) {
                    $query->whereHas('team', fn ($q) => $q->where('user_id', $user->id));
                }
            })
            ->columns([
                TextColumn::make('team.name')
                    ->label('Nama Tim')
                    ->badge()
                    ->searchable()
                    ->toggleable()
                    ->hidden(!$isAdmin),
                SpatieMediaLibraryImageColumn::make('foto')
                    ->collection('foto')
                    ->imageGallery(),
                TextColumn::make('name')
                    ->label('Nama Staff')
                    ->searchable(),
                TextColumn::make('position')
                    ->label(label: 'Jabatan')
                    ->badge()
                    ->searchable(),
                SpatieMediaLibraryImageColumn::make('dokumen')
                    ->collection('dokumen')
                    ->circular()
                    ->stacked()
                    ->limit(3)
                    ->overlap(4)
                    ->remainingTextBadge(true)
                    ->imageGallery(),
                IconColumn::make('is_verified')
                    ->label('Verifikasi')
                    ->alignCenter()
                    ->tooltip(fn ($record) => $record->is_verified ? 'Diverifikasi' : 'Belum Diverifikasi')
                    ->boolean(),
                TextColumn::make('verification_notes')
                    ->label('Catatan')
                    ->placeholder('Tidak ada')
                    ->limit(20)
                    ->toggleable(),
                TextColumn::make('created_at')
                    ->label('Dibuat pada')
                    ->dateTime('d/m/y, H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->label('Diubah pada')
                    ->dateTime('d/m/y, H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                Action::make('verify_staff')
                        ->label('Verifikasi')
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->visible(fn (Staff $record): bool => 
                            auth()->user()->hasRole('admin') && !$record->is_verified
                        )
                        ->modalIcon('heroicon-o-exclamation-triangle')
                        ->modalAlignment(Alignment::Center)
                        ->modalHeading('Konfirmasi Verifikasi')
                        ->modalDescription('Apakah Anda yakin? Setelah status verifikasi ini disimpan, Anda tidak dapat mengubahnya kembali.')
                        ->modalSubmitActionLabel('Ya, Simpan Status')
                        ->modalHeading(fn (Staff $record): string => "Verifikasi Staff: {$record->name}")
                        ->modalWidth('md')
                        ->closeModalByClickingAway(false)
                        ->form([
                            Select::make('is_verified')
                                ->label('Status')
                                ->options([
                                    true => 'Verifikasi (Valid)',
                                    false => 'Tolak (Tidak Valid)',
                                ])
                                ->required()
                                ->live()
                                ->native(false)
                                ->default(fn (Staff $record) => $record->is_verified),

                            Textarea::make('verification_note')
                                ->label('Catatan / Alasan')
                                ->placeholder('Masukkan alasan jika ditolak...')
                                ->rows(3)
                                // Logika default value sesuai permintaan Anda
                                ->default(fn ($get) => $get('is_verified') == false ? 'Dokumen tidak valid, periksa kembali Dokumen anda' : '')
                                ->helperText('Catatan ini akan dikirimkan/dilihat oleh player.')
                                ->columnSpanFull(),
                        ])
                        ->action(function (Staff $record, array $data): void {
                            $record->update([
                                'is_verified' => $data['is_verified'],
                                'verification_note' => $data['verification_note'], // Pastikan kolom ini ada di database
                            ]);
                        })
                        ->successNotificationTitle('Status verifikasi berhasil diperbarui'),
                Action::make('print_id')
                    ->label('ID Card')
                    ->icon('heroicon-o-identification')
                    ->color('info')
                    ->modalContent(function ($record): View {
                        return view('filament.actions.staff-id-card', [
                            'record' => $record,
                        ]);
                    })
                    ->visible(fn (Staff $record): bool => $record->is_verified)
                    ->modalWidth('md')
                    ->modalSubmitAction(false)
                    ->modalFooterActions([]),
                ActionGroup::make([
                    ViewAction::make()
                        ->extraModalFooterActions(
                            fn (Action $action): array => [
                                $action->makeModalSubmitAction('createAnother', arguments: ['another' => true]),
                            ]
                        ),
                    EditAction::make(),
                    DeleteAction::make(),
                ])
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    BulkAction::make('verify_staff_bulk')
                            ->label('Verifikasi Massal')
                            ->icon('heroicon-o-check-badge')
                            ->color('success')
                            // Menampilkan modal konfirmasi sebelum eksekusi
                            ->requiresConfirmation()
                            ->modalIcon('heroicon-o-exclamation-triangle')
                            ->modalIconColor('warning')
                            
                            // Menampilkan jumlah staff di judul
                            ->modalHeading(fn (Collection $records): string => "Verifikasi " . $records->count() . " Staff")
                            
                            // Deskripsi dengan peringatan (hanya memproses yang is_verified = false)
                            ->modalDescription('Sistem hanya akan memproses staff yang belum terverifikasi. Catatan yang Anda tulis akan diterapkan ke semua staff terpilih.')
                            
                            ->form([
                                Select::make('is_verified')
                                    ->label('Status Baru')
                                    ->options([
                                        true => 'Verifikasi (Valid)',
                                        false => 'Tolak (Tidak Valid)',
                                    ])
                                    ->required()
                                    ->live()
                                    ->default(false),

                                Textarea::make('verification_note')
                                    ->label('Catatan / Alasan')
                                    ->rows(3)
                                    // Default value jika status ditolak
                                    ->default(fn ($get) => $get('is_verified') == false ? 'Dokumen tidak valid, periksa kembali Dokumen anda' : '')
                                    ->columnSpanFull(),
                            ])
                            ->action(function (Collection $records, array $data): void {
                                // Hanya memproses record yang is_verified-nya masih false
                                $filteredRecords = $records->where('is_verified', false);

                                $filteredRecords->each(function (Staff $staff) use ($data) {
                                    $staff->update([
                                        'is_verified' => $data['is_verified'],
                                        'verification_note' => $data['verification_note'],
                                    ]);
                                });

                                // Memberikan notifikasi sesuai jumlah yang benar-benar terupdate
                                $count = $filteredRecords->count();
                                if ($count > 0) {
                                    Notification::make()
                                        ->title("$count Player berhasil diperbarui")
                                        ->success()
                                        ->send();
                                } else {
                                    Notification::make()
                                        ->title("Tidak ada data yang perlu diperbarui")
                                        ->warning()
                                        ->send();
                                }
                            })
                            ->deselectRecordsAfterCompletion()
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageStaff::route('/'),
        ];
    }

    public static function getNavigationBadgeTooltip(): ?string
    {
        return 'Jumlah Staff yang belum diverifikasi';
    }

    public static function getNavigationBadge(): ?string
    {
        $user = auth()->user();
        $query = static::getModel()::where('is_verified', false);

        if (! $user->hasRole('admin')) {
            $query->where('team_id', $user->team_id);
        }

        $count = $query->count();

        return $count > 0 ? (string) $count : null;
    }
}
