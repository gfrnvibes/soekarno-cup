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
use Filament\Schemas\Components\Callout;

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
    // 1. Cari tim yang spesifik milik user yang sedang login
    $this->record = Team::where('user_id', auth()->id())->first() ?? new Team();

    // 2. Isi form state
    if ($this->record->exists) {
        // Jika tim ditemukan, tampilkan namanya
        $this->form->fill([
            'name' => $this->record->name,
            'user_name' => auth()->user()->name,
        ]);
    } else {
        // Jika user baru (belum punya tim), form nama tim akan kosong
        $this->form->fill([
            'name' => null, 
            'user_name' => auth()->user()->name,
        ]);
    }
}

protected function getFormSchema(): array
{
    return [
        Section::make('Identitas Tim')
            ->schema([
                Grid::make(2)
                ->schema([
                    // Gunakan nama kolom database langsung: 'name'
                    TextInput::make('name') 
                        ->label('Nama Tim')
                        ->required()
                        ->placeholder('Masukkan nama tim...'),

                    // Field virtual hanya untuk tampilan penanggung jawab
                    TextInput::make('user_name')
                        ->label('Penanggung Jawab'), // Tidak perlu dikirim ke database saat save

                    TextInput::make('asal_daerah')
                        ->label('Asal Daerah'), // Tidak perlu dikirim ke database saat save

                                    ]),
                Callout::make('Informasi Penting!')
                    ->description('Nama Tim harus berisi kata "Banteng" kemudian diikuti nama Provinsi. Contoh: Banteng DKI Jakarta')
                    ->info()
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
    $formState = $this->form->getState();

    // Sinkronisasi data form ke model
    $this->record->fill($formState);
    
    // Pastikan user_id tetap merujuk ke user yang login saat ini
    $this->record->user_id = auth()->id();

    $this->record->save();

    Notification::make()
        ->title('Data berhasil diperbarui!')
        ->success()
        ->send();
}

    public static function canAccess(): bool
    {
        return auth()->user()->hasRole('akun_tim');
    }
}
