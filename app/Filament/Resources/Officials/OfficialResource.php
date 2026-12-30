<?php

namespace App\Filament\Resources\Officials;

use UnitEnum;
use BackedEnum;
use App\Models\Official;
use Filament\Tables\Table;
use Filament\Schemas\Schema;
use Filament\Actions\EditAction;
use Filament\Resources\Resource;
use Filament\Actions\DeleteAction;
use Filament\Support\Icons\Heroicon;
use Filament\Actions\BulkActionGroup;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Actions\DeleteBulkAction;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\ImageColumn;
use Filament\Forms\Components\FileUpload;
use Filament\Tables\Filters\SelectFilter;
use App\Filament\Resources\Officials\Pages\ManageOfficials;

class OfficialResource extends Resource
{
    protected static ?string $model = Official::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedIdentification;
    protected static string|BackedEnum|null $activeNavigationIcon = Heroicon::Identification;
    protected static string|UnitEnum|null $navigationGroup = 'Pengaturan Website';
    protected static ?int $navigationSort = 2;
    protected static ?string $label = 'Pejabat & Tokoh';
    protected static ?string $pluralLabel = 'Pejabat & Tokoh';
    protected static ?string $navigationLabel = 'Foto & Identitas Pejabat';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(2)
                    ->schema([
                        FileUpload::make('photo')
                            ->label('Foto Pejabat')
                            ->image()
                            ->imageEditor()
                            ->disk('public')
                            ->directory('officials')
                            ->visibility('public')
                            ->maxSize(4096)
                            ->hintIcon('heroicon-m-information-circle', tooltip: 'Disarankan rasio potret 3:4 atau 4:5 (PNG/JPG, maks 4MB).')
                            ->columnSpanFull(),

                        TextInput::make('name')
                            ->label('Nama Lengkap & Gelar')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Contoh: H. Nama Pejabat, S.H.'),

                        TextInput::make('position')
                            ->label('Jabatan')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Contoh: Ketua Umum / Ketua Panitia'),

                        TextInput::make('organization')
                            ->label('Instansi / Organisasi')
                            ->maxLength(255)
                            ->default('Partai PDI Perjuangan')
                            ->placeholder('Contoh: Partai PDI Perjuangan'),

                        Select::make('placement')
                            ->label('Lokasi Tampil di Landing Page')
                            ->options(Official::placementOptions())
                            ->default(Official::PLACEMENT_GRID)
                            ->native(false)
                            ->required(),

                        Textarea::make('quote')
                            ->label('Kutipan Sambutan (Opsional)')
                            ->rows(3)
                            ->placeholder('Isi sambutan resmi (wajib diisi jika lokasi tampil = Pejabat Sambutan).')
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
                ImageColumn::make('photo')
                    ->label('Foto')
                    ->disk('public')
                    ->square()
                    ->size(52)
                    ->defaultImageUrl(asset('logo.png')),

                TextColumn::make('name')
                    ->label('Nama Pejabat')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('position')
                    ->label('Jabatan')
                    ->searchable()
                    ->description(fn (Official $record): ?string => $record->organization),

                TextColumn::make('placement')
                    ->label('Lokasi Tampil')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => Official::placementOptions()[$state] ?? $state)
                    ->color(fn (string $state): string => match ($state) {
                        Official::PLACEMENT_HERO => 'danger',
                        Official::PLACEMENT_GREETING => 'warning',
                        default => 'info',
                    }),

                TextColumn::make('sort_order')
                    ->label('Urutan')
                    ->sortable()
                    ->alignCenter(),

                IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean()
                    ->alignCenter(),
            ])
            ->filters([
                SelectFilter::make('placement')
                    ->label('Lokasi Tampil')
                    ->options(Official::placementOptions()),
            ])
            ->recordActions([
                EditAction::make()
                    ->modalWidth('xl'),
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
            'index' => ManageOfficials::route('/'),
        ];
    }
}
