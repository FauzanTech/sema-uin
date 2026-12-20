<?php

namespace App\Filament\Resources\Halaman\Pages;

use App\Filament\Resources\Halaman\HalamanResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditHalaman extends EditRecord
{
    protected static string $resource = HalamanResource::class;

    protected function getHeaderActions(): array
    {
        return [DeleteAction::make()];
    }
}
