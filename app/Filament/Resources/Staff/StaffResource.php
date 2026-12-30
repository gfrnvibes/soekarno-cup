<?php

namespace App\Filament\Resources\Staff;

use App\Filament\Resources\Staff\Pages\ManageStaff;
use App\Models\Player;
use App\Models\Staff;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\SpatieMediaLibraryImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Alignment;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Grouping\Group;
use Filament\Tables\Table;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use UnitEnum;

class StaffResource extends Resource
{
    protected static ?string $model = Staff::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUsers;
    protected static string|BackedEnum|null $activeNavigationIcon = Heroicon::Users;
    protected static ?int $navigationSort = 4;
    protected static ?string $navigationLabel = 'Pendaftaran Official Awal';
    protected static string|UnitEnum|null $navigationGroup = 'Kelola Pendaftaran Tim';
    

    public static function form(Schema $schema): Schema
    {
        $user = Auth::user();
        $isAdmin = $user->hasRole('admin');
        $myTeamId = $user->team?->id;

        return $schema
            ->components([
                Fieldset::make('Identitas Diri')
                        ->columns([
                            'default' => 1,
                            'md' => 3,
                            'xl' => 3,
                        ])
                    ->schema([
                        // Grid::make(3)
                        //     ->schema([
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
        
                                Select::make('is_verified')
                                    ->label('Verifikasi')
                                    ->options([
                                        '1' => 'Ya, Verifikasi Sekarang',
                                        '0' => 'Tidak, Verifikasi Nanti',
                                    ])
                                    ->default(1)
                                    ->required()
                                    ->native(false)
                                    ->visible(fn () => $isAdmin)
                                    
                            // ])
                ])->columnSpanFull(),
                Fieldset::make('Berkas Pendukung')
                    ->columnSpanFull()
                        ->columns([
                            'default' => 1,
                            'md' => 3,
                            'xl' => 3,
                        ])
                    ->schema([
                        // Grid::make(3)
                        //     ->schema([
                                SpatieMediaLibraryFileUpload::make('foto')
                                    ->label('Foto')
                                    ->required()
                                    ->maxSize(2048)
                                    ->image()
                                    ->openable()
                                    ->previewable(false)
                                    ->collection('foto')
                                    ->conversion('preview')
                                    ->disk('public')
                                    ->conversionsDisk('public'),
                                            
                                        SpatieMediaLibraryFileUpload::make('kartu_identitas')
                                            ->label('KTP/SIM/Kartu Pelajar')
                                            ->required()
                                            ->image()                                    
                                            ->maxSize(2048)                                   
                                            ->previewable(false)
                                            ->openable()
                                            ->collection('kartu_identitas')
                                            ->conversion('preview')
                                            ->disk('public')
                                            ->conversionsDisk('public'),
        
                                        SpatieMediaLibraryFileUpload::make('ijazah')
                                            ->label('Ijazah Terakhir')
                                            ->required()
                                            ->image()                                   
                                            ->maxSize(2048)                                    
                                            ->previewable(false)
                                            ->openable()
                                            ->collection('ijazah')
                                            ->conversion('preview')
                                            ->disk('public')
                                            ->conversionsDisk('public'),
        
                                        SpatieMediaLibraryFileUpload::make('kk')
                                            ->label('Kartu Kelurga')
                                            ->required()
                                            ->image()                                   
                                            ->maxSize(2048)                                    
                                            ->previewable(false)
                                            ->openable()
                                            ->collection('kk')
                                            ->conversion('preview')
                                            ->disk('public')
                                            ->conversionsDisk('public'),
        
                                        SpatieMediaLibraryFileUpload::make('akta_kelahiran')
                                            ->label('Akta Kelahiran')
                                            ->required()
                                            ->image()                                    
                                            ->maxSize(2048)                                    
                                            ->previewable(false)
                                            ->openable()
                                            ->collection('akta_kelahiran')
                                            ->conversion('preview')
                                            ->disk('public')
                                            ->conversionsDisk('public'),
                            // ])
                    ]),
            ]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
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
                        // Grid::make(3)
                        //     ->schema([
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
                            // ])
                    ])->columnSpanFull()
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
                // SpatieMediaLibraryImageColumn::make('dokumen')
                //     ->collection('dokumen')
                //     ->circular()
                //     ->stacked()
                //     ->limit(3)
                //     ->overlap(4)
                //     ->remainingTextBadge(true)
                //     ->imageGallery(),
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
                SelectFilter::make('competitions')
                    ->label('Kompetisi yang diikuti')
                    ->relationship('competitions', 'name', hasEmptyOption: true)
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
            )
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
                                ->hintIcon('heroicon-m-information-circle', tooltip: 'Catatan ini akan dikirimkan/dilihat oleh staf/tim.')
                                ->columnSpanFull(),
                        ])
                        ->action(function (Staff $record, array $data): void {
                            $record->update([
                                'is_verified' => $data['is_verified'],
                                'verification_note' => $data['verification_note'],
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
                    ->visible(fn (Staff $record): bool => 
                        auth()->user()->hasRole('admin') &&
                        $record->is_verified &&
                        $record->team->competitions()
                            ->wherePivot('is_approved', true)
                            ->exists()
                    )
                    ->modalWidth('md')
                    ->modalSubmitAction(false)
                    ->modalFooterActions([]),
                ActionGroup::make([
                    ViewAction::make(),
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
                            ->requiresConfirmation()
                            ->modalIcon('heroicon-o-exclamation-triangle')
                            ->modalIconColor('warning')                            
                            ->modalHeading(fn (Collection $records): string => "Verifikasi " . $records->count() . " Staff")                           
                            ->modalDescription('Sistem hanya akan memproses staff yang belum terverifikasi. Catatan yang Anda tulis akan diterapkan ke semua staff terpilih.')                                    
                            ->form([
                                Select::make('is_verified')
                                    ->label('Status Baru')
                                    ->options([
                                        true => 'Verifikasi (Valid)',
                                        false => 'Tolak (Tidak Valid)',
                                    ])
                                    ->required()
                                    ->default(true)
                                    ->native(false),

                                Textarea::make('verification_note')
                                    ->label('Catatan / Alasan')
                                    ->rows(3)
                                    ->columnSpanFull(),
                            ])
                            ->action(function (Collection $records, array $data): void {
                                $filteredRecords = $records->where('is_verified', false);

                                $filteredRecords->each(function (Staff $staff) use ($data) {
                                    $staff->update([
                                        'is_verified' => $data['is_verified'],
                                        'verification_note' => $data['verification_note'],
                                    ]);
                                });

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
