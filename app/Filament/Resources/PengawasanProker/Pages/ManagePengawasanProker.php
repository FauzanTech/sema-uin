<?php

namespace App\Filament\Resources\PengawasanProker\Pages;

use App\Filament\Resources\PengawasanProker\PengawasanProkerResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManagePengawasanProker extends ManageRecords
{
    protected static string $resource = PengawasanProkerResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
