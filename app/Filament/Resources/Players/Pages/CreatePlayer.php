<?php

namespace App\Filament\Resources\Players\Pages;

use App\Filament\Resources\Players\PlayerResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Contracts\Support\Htmlable;

class CreatePlayer extends CreateRecord
{
    protected static string $resource = PlayerResource::class;

    public function getTitle(): string | Htmlable
    {
        return __('Buat Pemain Baru');
    }
}
    