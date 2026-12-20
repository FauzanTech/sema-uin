<?php

namespace App\Filament\Resources\Galeri\Pages;

use App\Filament\Resources\Galeri\GaleriResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditGaleri extends EditRecord
{
    protected static string $resource = GaleriResource::class;

    protected function getHeaderActions(): array
    {
        return [DeleteAction::make()];
    }
}
