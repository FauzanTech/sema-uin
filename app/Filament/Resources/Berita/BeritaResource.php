<?php

namespace App\Filament\Resources\Berita;

use App\Enums\KategoriBerita;
use App\Enums\StatusBerita;
use App\Models\Berita;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\RestoreBulkAction;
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
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use UnitEnum;

class BeritaResource extends Resource
{
    protected static ?string $model = Berita::class;

    protected static ?string $slug = 'berita';

    protected static ?string $modelLabel = 'berita';

    protected static ?string $pluralModelLabel = 'Berita';

    protected static ?string $recordTitleAttribute = 'judul';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedNewspaper;

    protected static string|UnitEnum|null $navigationGroup = 'Konten';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(3)->components([
            Section::make('Artikel')->columnSpan(2)->schema([
                TextInput::make('judul')->required()->maxLength(255),
                Textarea::make('ringkasan')->rows(2)->maxLength(300)->helperText('Tampil di kartu berita & hasil pencarian Google.'),
                RichEditor::make('isi')->required()
                    ->toolbarButtons([['bold', 'italic', 'underline', 'link'], ['h2', 'h3'], ['bulletList', 'orderedList', 'blockquote'], ['undo', 'redo']]),
            ]),
            Section::make('Publikasi')->columnSpan(1)->schema([
                Select::make('kategori')->options(KategoriBerita::class)->required()->native(false),
                Select::make('status')->options(StatusBerita::class)->required()->default(StatusBerita::Draf->value)->native(false),
                DateTimePicker::make('published_at')->label('Terbit pada')->native(false)->default(now()),
                FileUpload::make('cover_path')->label('Gambar sampul')->image()->disk('public')->directory('berita')
                    ->maxSize(config('sema.upload.gambar'))->imageEditor()
                    ->helperText('Otomatis dikonversi ke WebP setelah disimpan.'),
                TextInput::make('cover_alt')->label('Teks alternatif sampul')->maxLength(255)
                    ->helperText('Deskripsikan isi gambar untuk pembaca layar.'),
                TextInput::make('slug')->maxLength(255)->unique(ignoreRecord: true)->helperText('Kosongkan untuk otomatis.'),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('published_at', 'desc')
            ->columns([
                ImageColumn::make('cover_path')->label('')->disk('public')->square()->size(48),
                TextColumn::make('judul')->searchable()->wrap()->weight('medium'),
                TextColumn::make('kategori')->badge(),
                TextColumn::make('status')->badge(),
                TextColumn::make('published_at')->label('Terbit')->dateTime('d M Y')->sortable(),
                TextColumn::make('dibaca')->numeric()->sortable(),
            ])
            ->filters([
                SelectFilter::make('kategori')->options(KategoriBerita::class),
                SelectFilter::make('status')->options(StatusBerita::class),
                TrashedFilter::make(),
            ])
            ->recordActions([
                Action::make('lihat')->icon(Heroicon::OutlinedArrowTopRightOnSquare)->color('gray')
                    ->url(fn (Berita $b) => route('berita.tampil', $b->slug), true)->visible(fn (Berita $b) => $b->status === StatusBerita::Terbit),
                EditAction::make(),
            ])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make(), RestoreBulkAction::make()])]);
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()->withoutGlobalScopes([SoftDeletingScope::class]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBerita::route('/'),
            'create' => Pages\CreateBerita::route('/create'),
            'edit' => Pages\EditBerita::route('/{record}/edit'),
        ];
    }
}
