<?php

namespace App\Filament\Resources\Galeri;

use App\Models\Galeri;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class GaleriResource extends Resource
{
    protected static ?string $model = Galeri::class;

    protected static ?string $slug = 'galeri';

    protected static ?string $modelLabel = 'album';

    protected static ?string $pluralModelLabel = 'Galeri';

    protected static ?string $recordTitleAttribute = 'judul';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPhoto;

    protected static string|UnitEnum|null $navigationGroup = 'Konten';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Album')->columns(2)->schema([
                TextInput::make('judul')->required()->maxLength(255)->columnSpanFull(),
                DatePicker::make('tanggal')->required()->native(false)->default(now()),
                Select::make('sidang_id')->label('Terkait sidang')->relationship('sidang', 'judul')->searchable()->preload(),
                Textarea::make('deskripsi')->rows(2)->columnSpanFull(),
                DateTimePicker::make('published_at')->label('Tampil publik sejak')->native(false)->default(now()),
                TextInput::make('slug')->maxLength(255)->unique(ignoreRecord: true)->helperText('Kosongkan untuk otomatis.'),
            ]),
            Section::make('Foto')->schema([
                Repeater::make('foto')->relationship()->orderColumn('urutan')->reorderable()->collapsible()
                    ->itemLabel(fn (array $state) => $state['alt_text'] ?? 'Foto')
                    ->grid(2)
                    ->schema([
                        FileUpload::make('path')->label('Foto')->image()->disk('public')->directory('galeri')->required()
                            ->maxSize(config('sema.upload.gambar')),
                        TextInput::make('alt_text')->label('Teks alternatif')->required()->maxLength(255)
                            ->helperText('Wajib: deskripsikan foto untuk pembaca layar.'),
                        TextInput::make('caption')->maxLength(255),
                    ]),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn ($query) => $query->withCount('foto'))
            ->defaultSort('tanggal', 'desc')
            ->columns([
                TextColumn::make('judul')->searchable()->wrap()->weight('medium'),
                TextColumn::make('tanggal')->date('d M Y')->sortable(),
                TextColumn::make('foto_count')->label('Foto')->badge(),
                TextColumn::make('published_at')->label('Publik')->dateTime('d M Y')->placeholder('Belum'),
            ])
            ->recordActions([EditAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListGaleri::route('/'),
            'create' => Pages\CreateGaleri::route('/create'),
            'edit' => Pages\EditGaleri::route('/{record}/edit'),
        ];
    }
}
