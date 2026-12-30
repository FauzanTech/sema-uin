<?php

namespace App\Filament\Resources\Opini\Pages;

use App\Filament\Resources\Opini\OpiniResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListOpini extends ListRecords
{
    protected static string $resource = OpiniResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
