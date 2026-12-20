<?php

namespace App\Filament\Resources\Komisi\Pages;

use App\Filament\Resources\Komisi\KomisiResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageKomisi extends ManageRecords
{
    protected static string $resource = KomisiResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
