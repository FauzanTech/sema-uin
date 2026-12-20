<?php

namespace App\Filament\Resources\KategoriAspirasi;

use App\Models\KategoriAspirasi;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class KategoriAspirasiResource extends Resource
{
    protected static ?string $model = KategoriAspirasi::class;

    protected static ?string $modelLabel = 'kategori aspirasi';

    protected static ?string $pluralModelLabel = 'Kategori Aspirasi';

    protected static ?string $recordTitleAttribute = 'nama';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTag;

    protected static string|UnitEnum|null $navigationGroup = 'Aspirasi';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            TextInput::make('nama')->required()->maxLength(255),
            TextInput::make('slug')->required()->maxLength(255)->unique(ignoreRecord: true),
            Select::make('komisi_default_id')->label('Diteruskan otomatis ke')->relationship('komisiDefault', 'nama')->required(),
            Toggle::make('is_aktif')->label('Aktif di form publik')->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nama')->weight('medium'),
                TextColumn::make('komisiDefault.nama')->label('Komisi tujuan'),
                IconColumn::make('is_aktif')->label('Aktif')->boolean(),
            ])
            ->filters([])
            ->recordActions([EditAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManageKategoriAspirasi::route('/')];
    }
}
