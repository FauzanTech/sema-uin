<?php

namespace App\Filament\Resources\Regulasi\Pages;

use App\Filament\Resources\Regulasi\RegulasiResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditRegulasi extends EditRecord
{
    protected static string $resource = RegulasiResource::class;

    protected function getHeaderActions(): array
    {
        return [DeleteAction::make(), RestoreAction::make(), ForceDeleteAction::make()];
    }
}
