<?php

namespace App\Filament\Resources\Komisi;

use App\Models\Komisi;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class KomisiResource extends Resource
{
    protected static ?string $model = Komisi::class;

    protected static ?string $modelLabel = 'komisi';

    protected static ?string $pluralModelLabel = 'Komisi';

    protected static ?string $recordTitleAttribute = 'nama';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSquares2x2;

    protected static string|UnitEnum|null $navigationGroup = 'Organisasi';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            TextInput::make('nama')->required()->maxLength(255)->helperText('Format: "Komisi A (Hukum & Regulasi)"')->columnSpanFull(),
            TextInput::make('singkatan')->required()->maxLength(10),
            TextInput::make('urutan')->numeric()->default(0),
            Textarea::make('deskripsi')->rows(3)->columnSpanFull(),
            TagsInput::make('tugas')->label('Tugas / ruang lingkup')->placeholder('Ketik lalu Enter')->columnSpanFull(),
            TextInput::make('slug')->maxLength(255)->unique(ignoreRecord: true)->helperText('Kosongkan untuk otomatis.'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->defaultSort('urutan')
            ->columns([
                TextColumn::make('singkatan')->weight('bold'),
                TextColumn::make('nama')->searchable(),
                TextColumn::make('urutan')->sortable(),
            ])
            ->filters([])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManageKomisi::route('/')];
    }
}
