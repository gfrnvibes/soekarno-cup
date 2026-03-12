<?php

namespace App\Filament\Pages;

use App\Filament\Pages\TeamRegistration\ListRegistration;
use App\Models\Team;
use BackedEnum;
use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Actions\Action;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Repeater\TableColumn;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Callout;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Support\Enums\Alignment;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use UnitEnum;

class MyTeam extends Page implements HasForms
{
    use InteractsWithForms;

    protected string $view = 'filament.pages.my-team';
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;
    protected static string|BackedEnum|null $activeNavigationIcon = Heroicon::UserGroup;
    protected static ?int $navigationSort = 1;
    protected static string|UnitEnum|null $navigationGroup = 'Kelola Pendaftaran Tim';
    protected static ?string $title = 'Pendaftaran Tim Saya';
    protected static ?string $navigationLabel = 'Pendaftaran Tim Saya';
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
                'user_id' => $this->record->user_id,
                'user_name' => auth()->user()->name,
            ]);
        } else {
            $this->form->fill([
                'name' => null,
                'asal_daerah' => null, 
                'user_id' => auth()->id(),
                'user_name' => auth()->user()->name,
            ]);
        }
    }

    protected function getFormSchema(): array
    {
        return [
            Section::make('Identitas Tim')
                ->schema([

            Callout::make('Pendaftaran Tim Berhasil Disetujui!')
                ->description('Unduh Surat Keputusan (SK) di bawah sebagai keabsahan untuk mengikuti Kompetisi!')
                ->success()
                ->visible(function (?Team $record): bool {
                    $user = auth()->user();
                    if (!$record || !$user || $record->user_id !== $user->id || !$record->is_verified) {
                        return false;
                    }
                    $hasStaff = $record->staffs()->exists();
                    $hasPlayers = $record->players()->exists();
                    if (!$hasStaff || !$hasPlayers) {
                        return false;
                    }
                    $hasUnverifiedStaff = $record->staffs()->where('is_verified', false)->exists();
                    $hasUnverifiedPlayer = $record->players()->where('is_verified', false)->exists();
                    if ($hasUnverifiedStaff || $hasUnverifiedPlayer) {
                        return false;
                    }
                    if (!$record->competitions()->wherePivot('is_approved', true)->exists()) {
                        return false;
                    }
                    return true;
                })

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

                    Callout::make('Tim kamu belum terdaftar di Kompetisi manapun!')
                        ->description('Segera lengkapi data Tim lalu daftarkan pada Kompetisi yang sedang Aktif!')
                        ->warning()
                        ->actions([
                            Action::make('Daftar Sekarang')
                                ->url(ListRegistration::getUrl())
                                ->button()
                        ])
                        ->visible(function (?Team $record): bool {
                            if (!$record) return false;

                            return !$record->competitions()->exists();
                        }),


                    Callout::make('Setelah Tim, semua Staff, dan semua Pemain Diverifikasi, Surat Keputusan dapat diunduh di laman ini.')
                        ->description(function (?Team $record): string {
                            if (!$record) return '';

                            $staffs = $record->staffs ?? collect();
                            $players = $record->players ?? collect();

                            // Logika Status
                            $teamStatus = $record->is_verified ? 'Sudah Diverifikasi' : 'Belum Diverifikasi';
                            
                            $staffStatus = ($staffs->isNotEmpty() && $staffs->every(fn($s) => $s->is_verified)) 
                                ? 'Sudah Diverifikasi' 
                                : 'Belum Diverifikasi';
                                
                            $playerStatus = ($players->isNotEmpty() && $players->every(fn($p) => $p->is_verified)) 
                                ? 'Sudah Diverifikasi' 
                                : 'Belum Diverifikasi';

                            return "Status saat ini = Tim: {$teamStatus} | Staff: {$staffStatus} | Player: {$playerStatus}";
                        })
                        ->info()
                        ->visible(function (?Team $record): bool {
                            if (!$record) return false;

                            // Ambil data
                            $staffs = $record->staffs ?? collect();
                            $players = $record->players ?? collect();

                            // Cek status masing-masing
                            $teamVerified = (bool) $record->is_verified;
                            $allStaffVerified = $staffs->isNotEmpty() && $staffs->every(fn ($s) => $s->is_verified);
                            $allPlayersVerified = $players->isNotEmpty() && $players->every(fn ($p) => $p->is_verified);

                            // Visible HANYA JIKA ada salah satu yang bernilai FALSE
                            return !$teamVerified || !$allStaffVerified || !$allPlayersVerified;
                        })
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
        return auth()->user()->hasRole('user');
    }
}
