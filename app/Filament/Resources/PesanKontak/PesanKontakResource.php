<?php

namespace App\Filament\Resources\PesanKontak;

use App\Models\PesanKontak;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class PesanKontakResource extends Resource
{
    protected static ?string $model = PesanKontak::class;

    protected static ?string $modelLabel = 'pesan';

    protected static ?string $pluralModelLabel = 'Pesan Kontak';

    protected static ?string $recordTitleAttribute = 'subjek';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedEnvelope;

    protected static string|UnitEnum|null $navigationGroup = 'Aspirasi';

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            TextInput::make('nama')->disabled(),
            TextInput::make('email')->disabled(),
            TextInput::make('subjek')->disabled()->columnSpanFull(),
            Textarea::make('pesan')->disabled()->rows(8)->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->defaultSort('created_at', 'desc')
            ->columns([
                IconColumn::make('dibaca_at')->label('Dibaca')->boolean()->state(fn ($record) => (bool) $record->dibaca_at),
                TextColumn::make('subjek')->searchable()->wrap()->weight('medium'),
                TextColumn::make('nama')->searchable(),
                TextColumn::make('email')->copyable(),
                TextColumn::make('created_at')->label('Masuk')->since()->sortable(),
            ])
            ->filters([])
            ->recordActions([ViewAction::make()->after(fn ($record) => $record->dibaca_at ?: $record->update(['dibaca_at' => now()])),
                Action::make('balas')->icon(Heroicon::OutlinedArrowUturnLeft)->color('gray')->url(fn ($record) => 'mailto:'.$record->email.'?subject='.rawurlencode('Re: '.$record->subjek)),
                DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManagePesanKontak::route('/')];
    }
}
