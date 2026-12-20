<?php

namespace App\Filament\Resources\Sidang;

use App\Enums\JenisSidang;
use App\Enums\StatusSidang;
use App\Models\Periode;
use App\Models\Sidang;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class SidangResource extends Resource
{
    protected static ?string $model = Sidang::class;

    protected static ?string $slug = 'sidang';

    protected static ?string $modelLabel = 'sidang/rapat';

    protected static ?string $pluralModelLabel = 'Sidang & Rapat';

    protected static ?string $recordTitleAttribute = 'judul';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendarDays;

    protected static string|UnitEnum|null $navigationGroup = 'Legislasi';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(3)->components([
            Section::make('Jadwal')->columnSpan(2)->columns(2)->schema([
                TextInput::make('judul')->required()->maxLength(255)->columnSpanFull(),
                Select::make('jenis')->options(JenisSidang::class)->required()->native(false)->live(),
                Select::make('komisi_id')->label('Komisi (untuk rapat komisi)')->relationship('komisi', 'nama'),
                DateTimePicker::make('mulai_at')->label('Mulai')->required()->native(false)->seconds(false),
                DateTimePicker::make('selesai_at')->label('Selesai')->native(false)->seconds(false)->after('mulai_at'),
                TextInput::make('lokasi')->required()->maxLength(255)->columnSpanFull(),
                Textarea::make('agenda')->rows(4)->columnSpanFull()->helperText('Satu poin per baris.'),
            ]),
            Section::make('Status')->columnSpan(1)->schema([
                Select::make('status')->options(StatusSidang::class)->required()->default(StatusSidang::Dijadwalkan->value)->native(false),
                Select::make('periode_id')->relationship('periode', 'nama')->required()
                    ->default(fn () => Periode::berjalan()?->id),
                DateTimePicker::make('published_at')->label('Tampil publik sejak')->native(false)->default(now()),
                TextInput::make('slug')->maxLength(255)->unique(ignoreRecord: true)->helperText('Kosongkan untuk otomatis.'),
            ]),
            Section::make('Notulensi')
                ->description('Isi setelah sidang selesai. Notulensi tampil publik setelah tanggal publikasinya diisi.')
                ->relationship('notulensi')
                ->collapsible()
                ->columnSpanFull()
                ->columns(2)
                ->schema([
                    Textarea::make('ringkasan_keputusan')->label('Keputusan (satu per baris)')->rows(4)->columnSpanFull(),
                    TextInput::make('hadir')->numeric()->minValue(0),
                    TextInput::make('total_anggota')->numeric()->minValue(0),
                    RichEditor::make('isi')->label('Isi notulensi')->columnSpanFull()
                        ->toolbarButtons([['bold', 'italic', 'link'], ['h2', 'h3'], ['bulletList', 'orderedList', 'blockquote'], ['undo', 'redo']]),
                    FileUpload::make('file_path')->label('PDF bertanda tangan')->disk('dokumen')->directory('notulensi')->visibility('private')
                        ->acceptedFileTypes(['application/pdf'])->maxSize(config('sema.upload.pdf')),
                    DateTimePicker::make('disahkan_at')->native(false),
                    DateTimePicker::make('published_at')->label('Notulensi tampil sejak')->native(false),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with(['komisi:id,singkatan', 'notulensi:id,sidang_id,published_at']))
            ->defaultSort('mulai_at', 'desc')
            ->columns([
                TextColumn::make('judul')->searchable()->wrap()->weight('medium'),
                TextColumn::make('jenis')->badge()->color('gray'),
                TextColumn::make('mulai_at')->label('Waktu')->dateTime('d M Y, H.i')->sortable(),
                TextColumn::make('lokasi')->toggleable(),
                TextColumn::make('status')->badge(),
                IconColumn::make('notulensi')->label('Notulensi')->boolean()
                    ->state(fn (Sidang $s) => (bool) $s->notulensi?->published_at),
            ])
            ->filters([
                SelectFilter::make('jenis')->options(JenisSidang::class),
                SelectFilter::make('status')->options(StatusSidang::class),
                SelectFilter::make('periode_id')->label('Periode')->relationship('periode', 'nama'),
            ])
            ->recordActions([
                Action::make('lihat')->icon(Heroicon::OutlinedArrowTopRightOnSquare)->color('gray')
                    ->url(fn (Sidang $s) => route('sidang.tampil', $s->slug), true)->visible(fn (Sidang $s) => (bool) $s->published_at),
                EditAction::make(),
            ])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSidang::route('/'),
            'create' => Pages\CreateSidang::route('/create'),
            'edit' => Pages\EditSidang::route('/{record}/edit'),
        ];
    }
}
