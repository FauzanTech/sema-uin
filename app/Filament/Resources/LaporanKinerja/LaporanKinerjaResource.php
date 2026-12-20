<?php

namespace App\Filament\Resources\LaporanKinerja;

use App\Enums\JenisLaporan;
use App\Models\LaporanKinerja;
use App\Models\Periode;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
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

class LaporanKinerjaResource extends Resource
{
    protected static ?string $model = LaporanKinerja::class;

    protected static ?string $modelLabel = 'laporan';

    protected static ?string $pluralModelLabel = 'Laporan Kinerja & LPJ';

    protected static ?string $recordTitleAttribute = 'judul';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentChartBar;

    protected static string|UnitEnum|null $navigationGroup = 'Legislasi';

    protected static ?int $navigationSort = 4;

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            Select::make('periode_id')->relationship('periode', 'nama')->required()->default(fn () => Periode::berjalan()?->id),
            Select::make('jenis')->options(JenisLaporan::class)->required()->native(false),
            TextInput::make('judul')->required()->maxLength(255)->columnSpanFull(),
            Select::make('semester')->options([1 => 'Semester 1', 2 => 'Semester 2']),
            DateTimePicker::make('published_at')->label('Tampil publik sejak')->native(false),
            Textarea::make('ringkasan')->rows(3)->columnSpanFull(),
            FileUpload::make('file_path')->label('Dokumen PDF')->disk('dokumen')->directory('laporan')->visibility('private')->acceptedFileTypes(['application/pdf'])->maxSize(config('sema.upload.pdf'))->columnSpanFull(),
            TextInput::make('slug')->maxLength(255)->unique(ignoreRecord: true)->helperText('Kosongkan untuk otomatis.'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->modifyQueryUsing(fn ($query) => $query->with('periode:id,nama'))->defaultSort('published_at', 'desc')
            ->columns([
                TextColumn::make('judul')->searchable()->wrap()->weight('medium'),
                TextColumn::make('jenis')->badge(),
                TextColumn::make('periode.nama')->label('Periode'),
                TextColumn::make('published_at')->label('Publik')->dateTime('d M Y')->placeholder('Belum'),
                TextColumn::make('jumlah_unduh')->label('Unduh')->numeric(),
            ])
            ->filters([SelectFilter::make('jenis')->options(JenisLaporan::class)])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManageLaporanKinerja::route('/')];
    }
}
