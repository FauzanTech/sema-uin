<?php

namespace App\Filament\Resources\PengawasanProker;

use App\Enums\StatusProker;
use App\Models\PengawasanProker;
use App\Models\Periode;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use UnitEnum;

class PengawasanProkerResource extends Resource
{
    protected static ?string $model = PengawasanProker::class;

    protected static ?string $modelLabel = 'program kerja';

    protected static ?string $pluralModelLabel = 'Pengawasan Proker';

    protected static ?string $recordTitleAttribute = 'nama_program';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedEye;

    protected static string|UnitEnum|null $navigationGroup = 'Legislasi';

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            Select::make('periode_id')->relationship('periode', 'nama')->required()->default(fn () => Periode::berjalan()?->id),
            TextInput::make('lembaga')->default('BEM Universitas')->required()->maxLength(255),
            TextInput::make('bidang')->label('Bidang / kementerian')->maxLength(255),
            TextInput::make('nama_program')->required()->maxLength(255),
            Select::make('status')->options(StatusProker::class)->required()->native(false),
            TextInput::make('progres')->numeric()->minValue(0)->maxValue(100)->suffix('%')->required()->default(0),
            Select::make('laporan_kinerja_id')->label('Dirangkum di laporan')->relationship('laporan', 'judul'),
            Textarea::make('catatan_publik')->rows(2)->maxLength(500)->columnSpanFull()->helperText('Tampil di halaman Pengawasan.'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->modifyQueryUsing(fn ($query) => $query->with('periode:id,nama'))
            ->columns([
                TextColumn::make('nama_program')->searchable()->wrap()->weight('medium'),
                TextColumn::make('bidang')->searchable(),
                TextColumn::make('status')->badge(),
                TextColumn::make('progres')->suffix('%')->sortable(),
                TextColumn::make('periode.nama')->label('Periode')->toggleable(),
            ])
            ->filters([SelectFilter::make('status')->options(StatusProker::class), SelectFilter::make('periode_id')->label('Periode')->relationship('periode', 'nama')])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManagePengawasanProker::route('/')];
    }
}
