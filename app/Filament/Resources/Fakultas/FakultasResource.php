<?php

namespace App\Filament\Resources\Fakultas;

use App\Models\Fakultas;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class FakultasResource extends Resource
{
    protected static ?string $model = Fakultas::class;

    protected static ?string $modelLabel = 'program studi';

    protected static ?string $pluralModelLabel = 'Program Studi';

    protected static ?string $recordTitleAttribute = 'nama';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingLibrary;

    protected static string|UnitEnum|null $navigationGroup = 'Organisasi';

    protected static ?int $navigationSort = 4;

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            TextInput::make('nama')->required()->maxLength(255)->columnSpanFull(),
            TextInput::make('singkatan')->required()->maxLength(20),
            TextInput::make('slug')->maxLength(255)->unique(ignoreRecord: true)->helperText('Kosongkan untuk otomatis.'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->defaultSort('nama')
            ->columns([
                TextColumn::make('singkatan')->weight('bold'),
                TextColumn::make('nama')->searchable(),
            ])
            ->filters([])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManageFakultas::route('/')];
    }
}
