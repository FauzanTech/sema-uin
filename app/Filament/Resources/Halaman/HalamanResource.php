<?php

namespace App\Filament\Resources\Halaman;

use App\Models\Halaman;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

/**
 * Halaman statis. Untuk slug "tentang", tab "Konten terstruktur" mengisi
 * blok visi, misi, fungsi, tugas, wewenang, sejarah, dan filosofi logo/warna.
 */
class HalamanResource extends Resource
{
    protected static ?string $model = Halaman::class;

    protected static ?string $slug = 'halaman';

    protected static ?string $modelLabel = 'halaman';

    protected static ?string $pluralModelLabel = 'Halaman';

    protected static ?string $recordTitleAttribute = 'judul';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    protected static string|UnitEnum|null $navigationGroup = 'Konten';

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Tabs::make()->columnSpanFull()->tabs([
                Tab::make('Umum')->schema([
                    TextInput::make('judul')->required()->maxLength(255),
                    TextInput::make('slug')->required()->maxLength(255)->unique(ignoreRecord: true),
                    Textarea::make('ringkasan')->rows(3),
                    RichEditor::make('isi')->label('Isi / sejarah')
                        ->toolbarButtons([['bold', 'italic', 'link'], ['h2', 'h3'], ['bulletList', 'orderedList', 'blockquote'], ['undo', 'redo']]),
                ]),
                Tab::make('Konten terstruktur')->schema([
                    Textarea::make('blok.visi')->label('Visi')->rows(2),
                    Repeater::make('blok.misi')->label('Misi')->simple(TextInput::make('item')->required())->reorderable(),
                    Repeater::make('blok.fungsi')->label('Fungsi')->columns(3)->reorderable()->schema([
                        TextInput::make('judul')->required(),
                        Select::make('ikon')->options(['timbangan' => 'Timbangan', 'mata' => 'Mata', 'megafon' => 'Megafon', 'palu' => 'Palu', 'perisai' => 'Perisai', 'grup' => 'Grup']),
                        Textarea::make('deskripsi')->rows(2),
                    ]),
                    Repeater::make('blok.tugas')->label('Tugas')->simple(TextInput::make('item')->required())->reorderable(),
                    Repeater::make('blok.wewenang')->label('Wewenang')->simple(TextInput::make('item')->required())->reorderable(),
                ]),
                Tab::make('Sejarah & identitas')->schema([
                    Repeater::make('blok.sejarah')->label('Linimasa sejarah')->columns(3)->reorderable()->schema([
                        TextInput::make('tahun')->required()->maxLength(10),
                        TextInput::make('judul')->required(),
                        TextInput::make('deskripsi'),
                    ]),
                    Repeater::make('blok.filosofi_logo')->label('Filosofi logo')->columns(2)->reorderable()->schema([
                        TextInput::make('elemen')->required(),
                        Textarea::make('makna')->rows(2)->required(),
                    ]),
                    Repeater::make('blok.filosofi_warna')->label('Filosofi warna')->columns(3)->reorderable()->schema([
                        TextInput::make('nama')->required(),
                        ColorPicker::make('hex')->required(),
                        TextInput::make('makna'),
                    ]),
                ]),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('judul')->weight('medium'),
                TextColumn::make('slug')->fontFamily('mono'),
                TextColumn::make('updated_at')->label('Diperbarui')->since(),
            ])
            ->recordActions([EditAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListHalaman::route('/'),
            'create' => Pages\CreateHalaman::route('/create'),
            'edit' => Pages\EditHalaman::route('/{record}/edit'),
        ];
    }
}
