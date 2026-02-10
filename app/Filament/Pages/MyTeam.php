<?php

namespace App\Filament\Pages;

use UnitEnum;
use BackedEnum;
use App\Models\Team;
use Filament\Pages\Page;
use Filament\Actions\Action;
use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Auth;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Grid;
use Filament\Support\Enums\Alignment;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Callout;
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
        $this->record = Team::where('user_id', auth()->id())->first() ?? new Team();

        if ($this->record->exists) {
            $this->form->fill([
                'name' => $this->record->name,
                'asal_daerah' => $this->record->asal_daerah,
                'user_id' => $this->record->user_id, // Tambahkan ini
                'user_name' => auth()->user()->name,
            ]);
        } else {
            $this->form->fill([
                'name' => null,
                'asal_daerah' => null, 
                'user_id' => auth()->id(), // Default ke user yang sedang login
                'user_name' => auth()->user()->name,
            ]);
        }
    }

    protected function getFormSchema(): array
    {
        return [
            Section::make('Identitas Tim')
                ->schema([

                    Callout::make('Tim Berhasil Diverifikasi!')
                        ->description('Unduh Surat Keputusan di bawah.')
                        ->success()
                        ->visible(fn (Team $record): bool => $record->is_verified)
                        ->actions([
                            Action::make('download')
                                ->label('Unduh Surat')
                                ->icon(Heroicon::ArrowDownTray)
                                ->color('success')
                                ->button()
                                ->action(function ($record) {
                                    $pdf = Pdf::loadView('template-surat', ['record' => $record]);
                                    
                                    // Return stream agar langsung ter-download
                                    return response()->streamDownload(function () use ($pdf) {
                                        echo $pdf->output();
                                    }, "surat-{$record->id}.pdf");
                                }),
                        ]),

                    Grid::make(3)
                        ->schema([
                            TextInput::make('name') 
                                ->label('Nama Tim')
                                ->required()
                                ->disabled(fn (Team $record): bool => $record?->is_verified ?? false)
                                ->placeholder('Masukkan nama tim...'),


                            TextInput::make('asal_daerah')
                                ->label('Asal Daerah')
                                ->required()
                                ->disabled(fn (Team $record): bool => $record?->is_verified ?? false)
                                ->placeholder('Masukkan asal daerah...'),
                                    
                            TextInput::make('user_name')
                                ->label('Penanggung Jawab')
                                ->required()
                                ->disabled(fn (Team $record): bool => $record?->is_verified ?? false)
                                ->placeholder('Masukkan nama penanggung jawab...'),
                        ]),

                    Callout::make('Informasi Penting!')
                        ->description('Setelah Tim Diverifikasi, Surat Keputusan dapat diunduh di halaman ini.')
                        ->info()
                        ->visible(fn (Team $record): bool => !$record->is_verified)
                        ->footerActionsAlignment(Alignment::End)
                ])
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

        // 1. Update data Tim
        $this->record->fill([
            'name' => $formState['name'],
            'asal_daerah' => $formState['asal_daerah'],
        ]);
        
        // Pastikan user_id tetap konsisten
        $this->record->user_id = auth()->id();
        $this->record->save();

        // 2. Update Nama User di tabel 'users'
        $user = auth()->user();
        if ($user) {
            $user->update([
                'name' => $formState['user_name'],
            ]);
        }

        Notification::make()
            ->title('Data Tim berhasil diperbarui!')
            ->success()
            ->send();
    }

    public static function canAccess(): bool
    {
        return auth()->user()->hasRole('akun_tim');
    }
}
