<?php

namespace App\Filament\Resources\Periode\Pages;

use App\Filament\Resources\Periode\PeriodeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManagePeriode extends ManageRecords
{
    protected static string $resource = PeriodeResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
