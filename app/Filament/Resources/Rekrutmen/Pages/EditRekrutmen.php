<?php

namespace App\Filament\Resources\Rekrutmen\Pages;

use App\Filament\Resources\Rekrutmen\RekrutmenResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditRekrutmen extends EditRecord
{
    protected static string $resource = RekrutmenResource::class;

    protected function getHeaderActions(): array
    {
        return [DeleteAction::make()];
    }
}
