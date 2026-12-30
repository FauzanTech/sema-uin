<?php

namespace App\Filament\Resources\Opini;

use App\Enums\StatusOpini;
use App\Models\Opini;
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

class OpiniResource extends Resource
{
    protected static ?string $model = Opini::class;

    protected static ?string $slug = 'opini';

    protected static ?string $modelLabel = 'opini';

    protected static ?string $pluralModelLabel = 'Rubrik Opini';

    protected static ?string $recordTitleAttribute = 'judul';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPencilSquare;

    protected static string|UnitEnum|null $navigationGroup = 'Konten';

    protected static ?int $navigationSort = 2;

    public static function getNavigationBadge(): ?string
    {
        return (string) Opini::query()->where('status', StatusOpini::Menunggu)->count() ?: null;
    }

    public static function getNavigationBadgeColor(): string|array|null
    {
        return 'warning';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(3)->components([
            Section::make('Tulisan')->columnSpan(2)->columns(2)->schema([
                TextInput::make('judul')->required()->maxLength(255)->columnSpanFull(),
                TextInput::make('penulis')->required()->maxLength(120),
                TextInput::make('keterangan_penulis')->label('Jabatan / program studi')->maxLength(160),
                Textarea::make('ringkasan')->rows(2)->maxLength(300)->columnSpanFull()->helperText('Kosongkan untuk memakai awal tulisan.'),
                RichEditor::make('isi')->columnSpanFull()
                    ->required(fn (callable $get) => self::nilaiStatus($get('status')) === StatusOpini::Terbit->value)
                    ->helperText('Bila penulis hanya mengirim naskah, unduh lewat tombol "Naskah" di daftar lalu tempel isinya di sini sebelum diterbitkan.')
                    ->toolbarButtons([['bold', 'italic', 'underline', 'link'], ['h2', 'h3'], ['bulletList', 'orderedList', 'blockquote'], ['undo', 'redo']]),
            ]),
            Section::make('Tinjauan & publikasi')->columnSpan(1)->schema([
                Select::make('status')->options(StatusOpini::class)->required()->live()->default(StatusOpini::Menunggu->value)->native(false),
                DateTimePicker::make('published_at')->label('Terbit pada')->native(false)->helperText('Kosong = saat diterbitkan.'),
                Select::make('kategori')->options(array_combine(Opini::KATEGORI, Opini::KATEGORI))->native(false),
                TextInput::make('kontak_penulis')->label('Kontak penulis')->maxLength(120)->helperText('Hanya terlihat admin.'),
                FileUpload::make('foto_path')->label('Foto penulis')->image()->disk('public')->directory('opini')
                    ->maxSize(config('sema.upload.gambar'))->imageEditor()->helperText('Otomatis dikonversi ke WebP.'),
                TextInput::make('slug')->maxLength(255)->unique(ignoreRecord: true)->helperText('Kosongkan untuk otomatis.'),
            ]),
        ]);
    }

    private static function nilaiStatus(mixed $status): ?string
    {
        return $status instanceof StatusOpini ? $status->value : $status;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                ImageColumn::make('foto_path')->label('')->disk('public')->square()->size(48),
                TextColumn::make('judul')->searchable()->wrap()->weight('medium')
                    ->description(fn (Opini $record) => $record->penulis),
                TextColumn::make('kategori')->badge()->color('gray')->placeholder('—'),
                TextColumn::make('status')->badge()->sortable(),
                TextColumn::make('published_at')->label('Terbit')->dateTime('d M Y')->placeholder('—')->sortable(),
                TextColumn::make('created_at')->label('Masuk')->since()->sortable()->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('dibaca')->numeric()->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')->options(StatusOpini::class),
                SelectFilter::make('kategori')->options(array_combine(Opini::KATEGORI, Opini::KATEGORI)),
                TrashedFilter::make(),
            ])
            ->recordActions([
                Action::make('naskah')->icon(Heroicon::OutlinedArrowDownTray)->color('gray')
                    ->url(fn (Opini $record) => route('admin.naskah', $record->id))
                    ->visible(fn (Opini $record) => filled($record->naskah_path)),
                Action::make('lihat')->icon(Heroicon::OutlinedArrowTopRightOnSquare)->color('gray')
                    ->url(fn (Opini $record) => route('opini.tampil', $record->slug), true)
                    ->visible(fn (Opini $record) => $record->status === StatusOpini::Terbit),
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
            'index' => Pages\ListOpini::route('/'),
            'create' => Pages\CreateOpini::route('/create'),
            'edit' => Pages\EditOpini::route('/{record}/edit'),
        ];
    }
}
