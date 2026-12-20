<?php

namespace App\Filament\Resources\LaporanKinerja\Pages;

use App\Filament\Resources\LaporanKinerja\LaporanKinerjaResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageLaporanKinerja extends ManageRecords
{
    protected static string $resource = LaporanKinerjaResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
