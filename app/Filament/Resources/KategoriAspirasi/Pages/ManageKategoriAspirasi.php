<?php

namespace App\Filament\Resources\KategoriAspirasi\Pages;

use App\Filament\Resources\KategoriAspirasi\KategoriAspirasiResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageKategoriAspirasi extends ManageRecords
{
    protected static string $resource = KategoriAspirasiResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
