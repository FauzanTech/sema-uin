<?php

namespace App\Filament\Resources\Sidang\Pages;

use App\Filament\Resources\Sidang\SidangResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSidang extends ListRecords
{
    protected static string $resource = SidangResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
