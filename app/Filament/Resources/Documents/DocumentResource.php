<?php

namespace App\Filament\Resources\Documents;

use App\Filament\Resources\Documents\Pages\ManageDocuments;
use App\Models\TournamentDocument;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use UnitEnum;

class DocumentResource extends Resource
{
    protected static ?string $model = TournamentDocument::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentArrowDown;
    protected static string|BackedEnum|null $activeNavigationIcon = Heroicon::DocumentArrowDown;
    protected static string|UnitEnum|null $navigationGroup = 'Pengaturan Website';
    protected static ?int $navigationSort = 3;
    protected static ?string $label = 'Dokumen & Regulasi';
    protected static ?string $pluralLabel = 'Dokumen & Regulasi';
    protected static ?string $navigationLabel = 'Dokumen & Regulasi';

    public static function canAccess(): bool
    {
        return auth()->user()?->hasRole('admin') ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(2)
                    ->schema([
                        TextInput::make('title')
                            ->label('Judul Dokumen')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Contoh: Regulasi Resmi Soekarno Cup 2026'),

                        Select::make('category')
                            ->label('Kategori')
                            ->options(TournamentDocument::categoryOptions())
                            ->default('regulasi')
                            ->native(false)
                            ->required(),

                        Textarea::make('description')
                            ->label('Deskripsi Singkat')
                            ->rows(2)
                            ->placeholder('Penjelasan singkat isi dokumen...')
                            ->columnSpanFull(),

                        FileUpload::make('file_path')
                            ->label('Berkas Dokumen')
                            ->disk('public')
                            ->directory('documents')
                            ->visibility('public')
                            ->acceptedFileTypes([
                                'application/pdf',
                                'application/msword',
                                'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                                'application/vnd.ms-excel',
                                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                            ])
                            ->maxSize(10240)
                            ->required()
                            ->hintIcon('heroicon-m-information-circle', tooltip: 'Format PDF, Word, atau Excel (maks 10MB). File akan dapat diunduh publik dari landing page.')
                            ->columnSpanFull(),

                        TextInput::make('sort_order')
                            ->label('Urutan Tampil')
                            ->numeric()
                            ->default(0)
                            ->minValue(0),

                        Toggle::make('is_active')
                            ->label('Tampilkan di Landing Page')
                            ->default(true)
                            ->inline(false)
                            ->onColor('success')
                            ->offColor('danger'),
                    ])
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->columns([
                TextColumn::make('title')
                    ->label('Judul Dokumen')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->description(fn (TournamentDocument $record): ?string => $record->description),

                TextColumn::make('category')
                    ->label('Kategori')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => TournamentDocument::categoryOptions()[$state] ?? $state)
                    ->color(fn (string $state): string => match ($state) {
                        'regulasi' => 'danger',
                        'panduan' => 'warning',
                        'formulir' => 'info',
                        default => 'gray',
                    }),

                TextColumn::make('download_count')
                    ->label('Unduhan')
                    ->badge()
                    ->color('gray')
                    ->sortable()
                    ->alignCenter(),

                IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean()
                    ->alignCenter(),
            ])
            ->filters([
                SelectFilter::make('category')
                    ->label('Kategori')
                    ->options(TournamentDocument::categoryOptions())
                    ->native(false),
            ])
            ->recordActions([
                EditAction::make()->modalWidth('xl'),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageDocuments::route('/'),
        ];
    }
}
