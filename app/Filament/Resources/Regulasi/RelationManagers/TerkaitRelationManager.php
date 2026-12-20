<?php

namespace App\Filament\Resources\Regulasi\RelationManagers;

use App\Enums\JenisRelasiRegulasi;
use Filament\Actions\AttachAction;
use Filament\Actions\DetachAction;
use Filament\Forms\Components\Select;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

/** "Regulasi ini mengubah/mencabut/merujuk regulasi lain." */
class TerkaitRelationManager extends RelationManager
{
    protected static string $relationship = 'terkait';

    protected static ?string $title = 'Mengubah / mencabut regulasi lain';

    public function isReadOnly(): bool
    {
        return false;
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('judul')
            ->columns([
                TextColumn::make('judul')->wrap(),
                TextColumn::make('nomor')->placeholder('—'),
                TextColumn::make('pivot.jenis')->label('Hubungan')->badge()
                    ->formatStateUsing(fn ($state) => JenisRelasiRegulasi::tryFrom($state)?->label() ?? $state),
            ])
            ->headerActions([
                AttachAction::make()->label('Tambah relasi')->preloadRecordSelect()
                    ->recordSelectSearchColumns(['judul', 'nomor'])
                    ->schema(fn (AttachAction $action) => [
                        $action->getRecordSelect(),
                        Select::make('jenis')->label('Hubungan')->options(JenisRelasiRegulasi::options())->required(),
                    ]),
            ])
            ->recordActions([DetachAction::make()->label('Lepas')]);
    }
}
