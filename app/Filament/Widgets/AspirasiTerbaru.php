<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Aspirasi\AspirasiResource;
use App\Models\Aspirasi;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class AspirasiTerbaru extends TableWidget
{
    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    protected static ?string $heading = 'Aspirasi terbaru';

    public static function canView(): bool
    {
        return auth()->user()?->can('viewAny', Aspirasi::class) ?? false;
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(fn () => AspirasiResource::getEloquentQuery()->with(['kategori:id,nama', 'komisi:id,singkatan'])->latest()->limit(6))
            ->paginated(false)
            ->recordUrl(fn (Aspirasi $r) => AspirasiResource::getUrl('view', ['record' => $r]))
            ->columns([
                TextColumn::make('judul')->wrap()->weight('medium'),
                TextColumn::make('kategori.nama')->label('Kategori')->badge()->color('gray'),
                TextColumn::make('komisi.singkatan')->label('Komisi'),
                TextColumn::make('status')->badge(),
                TextColumn::make('created_at')->label('Masuk')->since(),
            ]);
    }
}
