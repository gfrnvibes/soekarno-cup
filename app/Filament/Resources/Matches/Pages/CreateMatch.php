<?php

namespace App\Filament\Resources\Matches\Pages;

use App\Filament\Resources\Matches\MatchResource;
use App\Models\Competition;
use App\Models\CompetitionMatch;
use App\Models\Team;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Repeater\TableColumn;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Model;

class CreateMatch extends CreateRecord
{
    protected static string $resource = MatchResource::class;

    protected static ?string $title = 'Tambah Jadwal & Skor Pertandingan';

    public function form(Schema $schema): Schema
    {
        $teamOptions = Team::query()->orderBy('name')->pluck('name', 'id')->toArray();

        return $schema
            ->components([
                Section::make('Pengaturan Umum')
                    ->description('Pilih kompetisi dan nilai default (opsional) yang akan diterapkan bila kolom baris tidak diisi.')
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                Select::make('competition_id')
                                    ->label('Kompetisi')
                                    ->options(fn (): array => Competition::query()->orderByDesc('is_active')->pluck('name', 'id')->toArray())
                                    ->searchable()
                                    ->native(false)
                                    ->required(),

                                TextInput::make('default_group_name')
                                    ->label('Grup Default')
                                    ->placeholder('Contoh: Grup A')
                                    ->hintIcon('heroicon-m-information-circle', tooltip: 'Dipakai otomatis bila kolom Grup pada baris pertandingan dikosongkan.'),

                                TextInput::make('default_venue')
                                    ->label('Stadion Default')
                                    ->placeholder('Contoh: Stadion Utama')
                                    ->hintIcon('heroicon-m-information-circle', tooltip: 'Dipakai otomatis bila kolom Stadion pada baris pertandingan dikosongkan.'),
                            ]),
                    ])
                    ->columnSpanFull(),

                Section::make('Daftar Pertandingan')
                    ->description('Tambahkan satu atau banyak pertandingan sekaligus dalam satu halaman.')
                    ->schema([
                        Repeater::make('matches')
                            ->label('Jadwal & Skor')
                            ->table([
                                TableColumn::make('Tim Home')->markAsRequired(),
                                TableColumn::make('Tim Away')->markAsRequired(),
                                TableColumn::make('Kick-off')->markAsRequired()->width('175px'),
                                TableColumn::make('Grup')->width('115px'),
                                TableColumn::make('Stadion')->width('150px'),
                                TableColumn::make('Status')->markAsRequired()->width('135px'),
                                TableColumn::make('H')->width('70px'),
                                TableColumn::make('A')->width('70px'),
                            ])
                            ->compact()
                            ->schema([
                                Select::make('home_team_id')
                                    ->label('Tim Home')
                                    ->options($teamOptions)
                                    ->searchable()
                                    ->native(false)
                                    ->required(),

                                Select::make('away_team_id')
                                    ->label('Tim Away')
                                    ->options($teamOptions)
                                    ->searchable()
                                    ->native(false)
                                    ->different('home_team_id')
                                    ->required(),

                                DateTimePicker::make('match_date')
                                    ->label('Kick-off')
                                    ->seconds(false)
                                    ->required(),

                                TextInput::make('group_name')
                                    ->label('Grup')
                                    ->placeholder('Grup A'),

                                TextInput::make('venue')
                                    ->label('Stadion')
                                    ->placeholder('Stadion...'),

                                Select::make('status')
                                    ->label('Status')
                                    ->options([
                                        CompetitionMatch::STATUS_SCHEDULED => 'Terjadwal',
                                        CompetitionMatch::STATUS_LIVE => 'LIVE',
                                        CompetitionMatch::STATUS_FINISHED => 'Selesai',
                                        CompetitionMatch::STATUS_POSTPONED => 'Ditunda',
                                    ])
                                    ->default(CompetitionMatch::STATUS_SCHEDULED)
                                    ->native(false)
                                    ->required(),

                                TextInput::make('home_score')
                                    ->label('H')
                                    ->numeric()
                                    ->minValue(0)
                                    ->placeholder('-'),

                                TextInput::make('away_score')
                                    ->label('A')
                                    ->numeric()
                                    ->minValue(0)
                                    ->placeholder('-'),
                            ])
                            ->defaultItems(3)
                            ->minItems(1)
                            ->addActionLabel('Tambah Baris Pertandingan')
                            ->reorderable(false),
                    ])
                    ->columnSpanFull(),
            ]);
    }

    protected function handleRecordCreation(array $data): Model
    {
        $competitionId = $data['competition_id'];
        $defaultGroup = $data['default_group_name'] ?? null;
        $defaultVenue = $data['default_venue'] ?? null;
        $rows = $data['matches'] ?? [];

        $firstCreated = null;
        $count = 0;

        foreach ($rows as $row) {
            $created = CompetitionMatch::create([
                'competition_id' => $competitionId,
                'home_team_id' => $row['home_team_id'],
                'away_team_id' => $row['away_team_id'],
                'match_date' => $row['match_date'],
                'group_name' => filled($row['group_name'] ?? null) ? $row['group_name'] : $defaultGroup,
                'venue' => filled($row['venue'] ?? null) ? $row['venue'] : $defaultVenue,
                'status' => $row['status'] ?? CompetitionMatch::STATUS_SCHEDULED,
                'home_score' => $row['home_score'] !== '' && $row['home_score'] !== null ? (int) $row['home_score'] : null,
                'away_score' => $row['away_score'] !== '' && $row['away_score'] !== null ? (int) $row['away_score'] : null,
            ]);

            $firstCreated ??= $created;
            $count++;
        }

        Notification::make()
            ->title("{$count} jadwal pertandingan berhasil disimpan!")
            ->success()
            ->send();

        return $firstCreated;
    }

    protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl('index');
    }

    protected function getCreatedNotification(): ?Notification
    {
        return null;
    }
}
