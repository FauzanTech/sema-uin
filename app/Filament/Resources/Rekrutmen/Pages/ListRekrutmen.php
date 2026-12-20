<?php

namespace App\Filament\Resources\Rekrutmen\Pages;

use App\Filament\Resources\Rekrutmen\RekrutmenResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListRekrutmen extends ListRecords
{
    protected static string $resource = RekrutmenResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
