<?php

namespace App\Filament\Pages;

use UnitEnum;
use BackedEnum;
use App\Models\Team;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Auth;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Grid;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Section;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Components\Repeater\TableColumn;

class MyTeam extends Page implements HasForms
{
    use InteractsWithForms;

    protected string $view = 'filament.pages.my-team';
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;
    protected static string|BackedEnum|null $activeNavigationIcon = Heroicon::UserGroup;
    protected static ?int $navigationSort = 1;
    protected static string|UnitEnum|null $navigationGroup = 'Kelola Tim';
    protected static ?string $title = 'Tim Saya';
    protected static ?string $navigationLabel = 'Tim Saya';
    public bool $isEditing = false;
    protected static string $resource = Team::class;

    public ?Team $record = null;
    public ?array $data = [];

    public function mount(): void
    {
        $this->record = Auth::user()->team ?? new Team();
        $this->isEditing = !$this->record->exists || !$this->record->is_verified;

        // 2. Isi state form ke properti $data
        $this->form->fill($this->record->attributesToArray());
    }

    // 3. Gunakan function form() alih-alih getFormSchema (standar Filament v3)
    protected function getFormSchema(): array
    {
        return [
            Section::make('Identitas Tim')
                ->schema([
                    Grid::make(2)->schema([
                        TextInput::make('name')
                            ->label('Nama Tim')
                            ->required()
                            ->disabled(fn() => !$this->isEditing),
    
                        TextInput::make('user_id')
                            ->label('Penanggung Jawab')
                            ->disabled(),
                    ])
                ])
                ->statePath('data'),
            Section::make('Identitas Staff')
                ->schema([
                    Repeater::make('staff')
                        ->table([
                            TableColumn::make('Nama Lengkap'),
                            TableColumn::make('Jabatan'),
                        ])
                        ->schema([
                            TextInput::make('name')
                                ->required(),
                            TextInput::make('jabatan')
                                ->required(),
                        ])
                ])
        ];
    }

    public function save(): void
    {
        // Mengambil data yang sudah divalidasi dari statePath('data')
        $data = $this->form->getState();

        if ($this->record->exists) {
            $this->record->update($data);
        } else {
            // Jika tim baru, hubungkan ke user yang sedang login
            $this->record = Auth::user()->team()->create($data);
        }

        $this->isEditing = false;

        Notification::make()->success()->title('Berhasil')->body('Data tim berhasil disimpan.')->send();
    }

    public static function canAccess(): bool
    {
        return auth()->user()->hasRole('akun_tim');
    }
}
