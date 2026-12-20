<?php

namespace App\Filament\Resources\Anggota;

use App\Enums\JabatanAnggota;
use App\Models\Anggota;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class AnggotaResource extends Resource
{
    protected static ?string $model = Anggota::class;

    protected static ?string $slug = 'anggota';

    protected static ?string $modelLabel = 'anggota';

    protected static ?string $pluralModelLabel = 'Anggota';

    protected static ?string $recordTitleAttribute = 'nama';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    protected static string|UnitEnum|null $navigationGroup = 'Organisasi';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(3)->components([
            Section::make('Profil')->columnSpan(2)->columns(2)->schema([
                TextInput::make('nama')->required()->maxLength(255)->columnSpanFull(),
                Select::make('fakultas_id')->relationship('fakultas', 'nama')->preload(),
                TextInput::make('prodi')->maxLength(255),
                TextInput::make('angkatan')->numeric()->minValue(2000)->maxValue(now()->year),
                TextInput::make('instagram')->prefix('@')->maxLength(60),
                Textarea::make('bio')->rows(3)->maxLength(500)->columnSpanFull(),
            ]),
            Section::make('Panggung')
                ->description('Tampil di halaman Struktur dan halaman profil pengurus. Tulis santai, seperti memperkenalkan diri ke teman baru.')
                ->columnSpan(2)->columns(2)->schema([
                    TextInput::make('kutipan')->label('Kalimat perkenalan / motto')->maxLength(200)->columnSpanFull()
                        ->placeholder('Suara mahasiswa nggak boleh berhenti di grup WhatsApp.'),
                    TagsInput::make('fokus')->label('Isu yang dikawal')->placeholder('Ketik lalu Enter')->columnSpanFull(),
                    TextInput::make('fakta_unik')->label('Fun fact')->maxLength(160)->columnSpanFull(),
                    TextInput::make('tiktok')->prefix('@')->maxLength(60),
                    TextInput::make('linkedin')->label('LinkedIn (username atau URL)')->maxLength(120),
                ]),
            Section::make('Foto')->columnSpan(1)->schema([
                FileUpload::make('foto_path')->hiddenLabel()->image()->avatar()->imageEditor()->disk('public')->directory('anggota')
                    ->maxSize(config('sema.upload.gambar'))->helperText('Rasio 4:5 disarankan. Dikonversi ke WebP.'),
                TextInput::make('slug')->maxLength(255)->unique(ignoreRecord: true)->helperText('Kosongkan untuk otomatis.'),
            ]),
            Section::make('Riwayat jabatan')->columnSpanFull()->schema([
                Repeater::make('keanggotaan')->relationship()->hiddenLabel()->columns(4)->defaultItems(0)
                    ->addActionLabel('Tambah jabatan')
                    ->schema([
                        Select::make('periode_id')->relationship('periode', 'nama')->required()->distinct(),
                        Select::make('jabatan')->options(JabatanAnggota::class)->required()->native(false),
                        Select::make('komisi_id')->relationship('komisi', 'nama')->helperText('Kosong untuk pimpinan.'),
                        TextInput::make('urutan')->numeric()->default(0),
                    ]),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with('fakultas:id,singkatan'))
            ->defaultSort('nama')
            ->columns([
                ImageColumn::make('foto_path')->label('')->disk('public')->circular()->size(40),
                TextColumn::make('nama')->searchable()->weight('medium'),
                TextColumn::make('fakultas.singkatan')->label('Fakultas'),
                TextColumn::make('prodi')->toggleable(),
                TextColumn::make('angkatan')->sortable(),
            ])
            ->filters([SelectFilter::make('fakultas_id')->label('Fakultas')->relationship('fakultas', 'nama')])
            ->recordActions([EditAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAnggota::route('/'),
            'create' => Pages\CreateAnggota::route('/create'),
            'edit' => Pages\EditAnggota::route('/{record}/edit'),
        ];
    }
}
