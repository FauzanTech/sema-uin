<?php

namespace App\Filament\Resources\Rekrutmen;

use App\Filament\Resources\Rekrutmen\RelationManagers\PendaftarRelationManager;
use App\Models\Periode;
use App\Models\Rekrutmen;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class RekrutmenResource extends Resource
{
    protected static ?string $model = Rekrutmen::class;

    protected static ?string $slug = 'rekrutmen';

    protected static ?string $modelLabel = 'rekrutmen';

    protected static ?string $pluralModelLabel = 'Rekrutmen';

    protected static ?string $recordTitleAttribute = 'judul';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserPlus;

    protected static string|UnitEnum|null $navigationGroup = 'Organisasi';

    protected static ?int $navigationSort = 5;

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(3)->components([
            Section::make('Informasi')->columnSpan(2)->schema([
                TextInput::make('judul')->required()->maxLength(255),
                Textarea::make('ringkasan')->rows(2)->maxLength(300),
                RichEditor::make('deskripsi')->toolbarButtons([['bold', 'italic', 'link'], ['h3', 'h4'], ['bulletList', 'orderedList'], ['undo', 'redo']]),
                TagsInput::make('persyaratan')->placeholder('Ketik lalu Enter'),
            ]),
            Section::make('Jadwal')->columnSpan(1)->schema([
                Select::make('periode_id')->relationship('periode', 'nama')->required()->default(fn () => Periode::berjalan()?->id),
                DateTimePicker::make('buka_at')->label('Dibuka')->required()->native(false),
                DateTimePicker::make('tutup_at')->label('Ditutup')->required()->native(false)->after('buka_at'),
                TextInput::make('slug')->maxLength(255)->unique(ignoreRecord: true)->helperText('Kosongkan untuk otomatis.'),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn ($query) => $query->withCount('pendaftar'))
            ->defaultSort('buka_at', 'desc')
            ->columns([
                TextColumn::make('judul')->searchable()->wrap()->weight('medium'),
                TextColumn::make('buka_at')->label('Dibuka')->dateTime('d M Y'),
                TextColumn::make('tutup_at')->label('Ditutup')->dateTime('d M Y'),
                TextColumn::make('status')->badge()
                    ->state(fn (Rekrutmen $r) => $r->isBuka() ? 'Dibuka' : ($r->belumDibuka() ? 'Segera' : 'Ditutup'))
                    ->color(fn ($state) => match ($state) {
                        'Dibuka' => 'success', 'Segera' => 'info', default => 'gray'
                    }),
                TextColumn::make('pendaftar_count')->label('Pendaftar')->badge(),
            ])
            ->recordActions([EditAction::make()]);
    }

    public static function getRelations(): array
    {
        return [PendaftarRelationManager::class];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRekrutmen::route('/'),
            'create' => Pages\CreateRekrutmen::route('/create'),
            'edit' => Pages\EditRekrutmen::route('/{record}/edit'),
        ];
    }
}
