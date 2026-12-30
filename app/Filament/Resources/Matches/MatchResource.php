<?php

namespace App\Filament\Resources\Matches;

use App\Filament\Resources\Matches\Pages\ManageMatches;
use App\Models\CompetitionMatch;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use UnitEnum;

class MatchResource extends Resource
{
    protected static ?string $model = CompetitionMatch::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendarDays;
    protected static string|BackedEnum|null $activeNavigationIcon = Heroicon::CalendarDays;
    protected static string|UnitEnum|null $navigationGroup = 'Kelola Kompetisi';
    protected static ?int $navigationSort = 3;
    protected static ?string $label = 'Jadwal & Skor';
    protected static ?string $pluralLabel = 'Jadwal & Skor';
    protected static ?string $navigationLabel = 'Jadwal & Skor';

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
                        Select::make('competition_id')
                            ->label('Kompetisi')
                            ->relationship('competition', 'name')
                            ->preload()
                            ->searchable()
                            ->native(false)
                            ->required()
                            ->columnSpanFull(),

                        Select::make('home_team_id')
                            ->label('Tim Tuan Rumah (Home)')
                            ->relationship('homeTeam', 'name')
                            ->preload()
                            ->searchable()
                            ->native(false)
                            ->required(),

                        Select::make('away_team_id')
                            ->label('Tim Tamu (Away)')
                            ->relationship('awayTeam', 'name')
                            ->preload()
                            ->searchable()
                            ->native(false)
                            ->different('home_team_id')
                            ->required(),

                        TextInput::make('group_name')
                            ->label('Grup / Kategori')
                            ->placeholder('Contoh: Grup A, Grup B, Semifinal')
                            ->hintIcon('heroicon-m-information-circle', tooltip: 'Digunakan untuk mengelompokkan tabel klasemen otomatis di halaman publik /pertandingan.'),

                        TextInput::make('round_name')
                            ->label('Babak / Matchday')
                            ->placeholder('Contoh: Matchday 1, Penyisihan, Final'),

                        DateTimePicker::make('match_date')
                            ->label('Tanggal & Waktu Kick-off')
                            ->seconds(false)
                            ->required(),

                        TextInput::make('venue')
                            ->label('Stadion / Lokasi')
                            ->placeholder('Contoh: Stadion Gelora Bung Karno'),

                        Select::make('status')
                            ->label('Status Pertandingan')
                            ->options(CompetitionMatch::statusOptions())
                            ->default(CompetitionMatch::STATUS_SCHEDULED)
                            ->native(false)
                            ->required(),

                        Grid::make(2)
                            ->schema([
                                TextInput::make('home_score')
                                    ->label('Skor Home')
                                    ->numeric()
                                    ->minValue(0)
                                    ->placeholder('-'),

                                TextInput::make('away_score')
                                    ->label('Skor Away')
                                    ->numeric()
                                    ->minValue(0)
                                    ->placeholder('-'),
                            ]),

                        Textarea::make('notes')
                            ->label('Catatan (Opsional)')
                            ->rows(2)
                            ->columnSpanFull(),
                    ])
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('match_date', 'desc')
            ->columns([
                TextColumn::make('match_date')
                    ->label('Jadwal')
                    ->dateTime('d M Y, H:i')
                    ->sortable()
                    ->description(fn (CompetitionMatch $record): ?string => $record->venue),

                TextColumn::make('matchup')
                    ->label('Pertandingan')
                    ->state(fn (CompetitionMatch $record): string => ($record->homeTeam?->name ?? '-') . ' vs ' . ($record->awayTeam?->name ?? '-'))
                    ->searchable(query: function ($query, string $search) {
                        $query->whereHas('homeTeam', fn ($q) => $q->where('name', 'ilike', "%{$search}%"))
                            ->orWhereHas('awayTeam', fn ($q) => $q->where('name', 'ilike', "%{$search}%"));
                    })
                    ->weight('bold')
                    ->description(fn (CompetitionMatch $record): string => collect([$record->competition?->name, $record->group_name, $record->round_name])->filter()->join(' • ')),

                TextColumn::make('score')
                    ->label('Skor')
                    ->state(fn (CompetitionMatch $record): string => $record->home_score !== null && $record->away_score !== null
                        ? "{$record->home_score} - {$record->away_score}"
                        : 'vs')
                    ->badge()
                    ->color(fn (CompetitionMatch $record): string => match ($record->status) {
                        CompetitionMatch::STATUS_LIVE => 'danger',
                        CompetitionMatch::STATUS_FINISHED => 'success',
                        default => 'gray',
                    })
                    ->alignCenter(),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => CompetitionMatch::statusOptions()[$state] ?? $state)
                    ->color(fn (string $state): string => match ($state) {
                        CompetitionMatch::STATUS_LIVE => 'danger',
                        CompetitionMatch::STATUS_FINISHED => 'success',
                        CompetitionMatch::STATUS_POSTPONED => 'warning',
                        default => 'info',
                    })
                    ->alignCenter(),
            ])
            ->filters([
                SelectFilter::make('competition_id')
                    ->label('Kompetisi')
                    ->relationship('competition', 'name')
                    ->preload()
                    ->native(false),

                SelectFilter::make('status')
                    ->label('Status')
                    ->options(CompetitionMatch::statusOptions())
                    ->native(false),
            ])
            ->recordActions([
                Action::make('input_score')
                    ->label('Skor')
                    ->icon('heroicon-o-trophy')
                    ->color('success')
                    ->modalHeading(fn (CompetitionMatch $record): string => ($record->homeTeam?->name ?? 'Home') . ' vs ' . ($record->awayTeam?->name ?? 'Away'))
                    ->modalWidth('md')
                    ->fillForm(fn (CompetitionMatch $record): array => [
                        'home_score' => $record->home_score ?? 0,
                        'away_score' => $record->away_score ?? 0,
                        'status' => $record->status === CompetitionMatch::STATUS_SCHEDULED ? CompetitionMatch::STATUS_FINISHED : $record->status,
                    ])
                    ->form([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('home_score')
                                    ->label('Skor Home')
                                    ->numeric()
                                    ->minValue(0)
                                    ->required(),
                                TextInput::make('away_score')
                                    ->label('Skor Away')
                                    ->numeric()
                                    ->minValue(0)
                                    ->required(),
                            ]),
                        Select::make('status')
                            ->label('Status')
                            ->options(CompetitionMatch::statusOptions())
                            ->native(false)
                            ->required(),
                    ])
                    ->action(function (CompetitionMatch $record, array $data): void {
                        $record->update($data);

                        Notification::make()
                            ->title('Skor pertandingan diperbarui!')
                            ->success()
                            ->send();
                    }),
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
            'index' => ManageMatches::route('/'),
        ];
    }
}
