<?php

namespace App\Filament\Resources\Aspirasi\Pages;

use App\Enums\StatusAspirasi;
use App\Filament\Resources\Aspirasi\AspirasiResource;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListAspirasi extends ListRecords
{
    protected static string $resource = AspirasiResource::class;

    public function getTabs(): array
    {
        $tabs = ['semua' => Tab::make('Semua')];

        foreach (StatusAspirasi::cases() as $s) {
            $tabs[$s->value] = Tab::make($s->label())
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', $s))
                ->badge(fn () => AspirasiResource::getEloquentQuery()->where('status', $s)->count() ?: null)
                ->badgeColor($s->getColor());
        }

        return $tabs;
    }
}
