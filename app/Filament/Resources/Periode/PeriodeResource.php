<?php

namespace App\Filament\Resources\Periode;

use App\Models\Periode;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class PeriodeResource extends Resource
{
    protected static ?string $model = Periode::class;

    protected static ?string $modelLabel = 'periode';

    protected static ?string $pluralModelLabel = 'Periode';

    protected static ?string $recordTitleAttribute = 'nama';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendar;

    protected static string|UnitEnum|null $navigationGroup = 'Organisasi';

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            TextInput::make('nama')->required()->placeholder('2026/2027')->maxLength(20),
            TextInput::make('slug')->required()->placeholder('2026-2027')->maxLength(20)->unique(ignoreRecord: true),
            DatePicker::make('mulai')->required()->native(false),
            DatePicker::make('selesai')->required()->native(false)->after('mulai'),
            TextInput::make('tema')->maxLength(255)->columnSpanFull(),
            Toggle::make('is_aktif')->label('Periode aktif')->helperText('Hanya satu periode yang aktif; mengaktifkan ini menonaktifkan yang lain.'),
            Textarea::make('sambutan_ketua')->rows(5)->columnSpanFull()->helperText('Pisahkan paragraf dengan baris kosong.'),
            FileUpload::make('foto_bersama_path')->label('Foto bersama')->image()->disk('public')->directory('periode')->maxSize(8192),
            TextInput::make('foto_bersama_caption')->label('Keterangan foto (juga alt text)')->maxLength(255),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->defaultSort('mulai', 'desc')
            ->columns([
                TextColumn::make('nama')->weight('bold'),
                TextColumn::make('tema')->wrap(),
                TextColumn::make('mulai')->date('d M Y'),
                TextColumn::make('selesai')->date('d M Y'),
                IconColumn::make('is_aktif')->label('Aktif')->boolean(),
            ])
            ->filters([])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManagePeriode::route('/')];
    }
}
