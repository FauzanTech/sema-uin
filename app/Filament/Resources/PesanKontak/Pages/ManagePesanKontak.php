<?php

namespace App\Filament\Resources\PesanKontak\Pages;

use App\Filament\Resources\PesanKontak\PesanKontakResource;
use Filament\Resources\Pages\ManageRecords;

class ManagePesanKontak extends ManageRecords
{
    protected static string $resource = PesanKontakResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
