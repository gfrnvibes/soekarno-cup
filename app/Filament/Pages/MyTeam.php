<?php

namespace App\Filament\Pages;

use UnitEnum;
use BackedEnum;
use App\Models\Team;
use Filament\Pages\Page;
use Filament\Actions\Action;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Auth;
use Filament\Forms\Components\Hidden;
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
use Illuminate\Contracts\Database\Eloquent\Builder;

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
    protected static string $resource = Team::class;

    public ?Team $record = null;
    public ?array $data = [];

    public function mount(): void
    {
        // Ambil record tunggal; jika belum ada, buat record baru
        $this->record = Team::first() ?? new Team();

        // Prefill form state dari model
        $this->form->fill($this->record->toArray());
    }

    // 3. Gunakan function form() alih-alih getFormSchema (standar Filament v3)
    protected function getFormSchema(): array
    {
        return [
            Section::make('Identitas Tim')
                ->schema([
                    Grid::make(2)
                    ->schema([
                        TextInput::make('record.name') // Nama kolom di tabel Teams
                            ->label('Nama Tim')
                            ->formatStateUsing(fn () => auth()->user()->team?->name)
                            ->required(),

                        TextInput::make('user.name') // Kita gunakan alias atau field virtual
                            ->label('Penanggung Jawab')
                            ->default(fn () => auth()->user()->name)
                            ->afterStateHydrated(fn ($component, $state) => $component->state(auth()->user()->name))
                            ->disabled()
                            ->dehydrated(),

                        // Hidden field untuk menyimpan user_id secara otomatis ke tabel teams
                        // Hidden::make('user_id')
                        //     ->default(fn () => auth()->id()),
                    ])
                ]),
        ];
    }

    protected function getFormModel(): Team
    {
        return $this->record;
    }

    protected function getFormStatePath(): string
    {
        return 'data';
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Save')
                ->submit('save'),
        ];
    }

    public function save(): void
    {
        $this->record->fill($this->form->getState());
        $this->record->save();

        Notification::make()
            ->title('Saved!')
            ->success()
            ->send();
    }

    public static function canAccess(): bool
    {
        return auth()->user()->hasRole('akun_tim');
    }
}
