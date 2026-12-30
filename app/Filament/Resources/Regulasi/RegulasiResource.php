<?php

namespace App\Filament\Resources\Regulasi;

use App\Enums\JenisRegulasi;
use App\Enums\StatusRegulasi;
use App\Filament\Resources\Regulasi\Pages\CreateRegulasi;
use App\Filament\Resources\Regulasi\Pages\EditRegulasi;
use App\Filament\Resources\Regulasi\Pages\ListRegulasi;
use App\Filament\Resources\Regulasi\RelationManagers\TerkaitRelationManager;
use App\Filament\Resources\Regulasi\RelationManagers\VersiRelationManager;
use App\Models\Regulasi;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use UnitEnum;

class RegulasiResource extends Resource
{
    protected static ?string $model = Regulasi::class;

    protected static ?string $slug = 'regulasi';

    protected static ?string $modelLabel = 'dokumen';

    protected static ?string $pluralModelLabel = 'Law & Track';

    protected static ?string $recordTitleAttribute = 'judul';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedScale;

    protected static string|UnitEnum|null $navigationGroup = 'Legislasi';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(3)->components([
            Section::make('Identitas dokumen')->columnSpan(2)->columns(2)->schema([
                Select::make('jenis')->options(JenisRegulasi::class)->required()->native(false),
                TextInput::make('nomor')->placeholder('03/PER/SEMA/XII/2026')->maxLength(60)
                    ->helperText('Kosongkan selama masih draf/pembahasan.'),
                TextInput::make('penerbit')->maxLength(120)->placeholder('SEMA-FSH, Dekan FSH, Rektor UIN Alauddin…')->columnSpanFull(),
                TextInput::make('judul')->required()->maxLength(255)->columnSpanFull(),
                TextInput::make('slug')->maxLength(255)->unique(ignoreRecord: true)->helperText('Kosongkan untuk dibuat otomatis dari judul.')->columnSpanFull(),
                Textarea::make('ringkasan')->rows(4)->maxLength(2000)->columnSpanFull()
                    ->helperText('Ringkasan singkat untuk daftar arsip dan mesin pencari.'),
            ]),
            Section::make('Status & publikasi')->columnSpan(1)->schema([
                Select::make('status')->options(StatusRegulasi::class)->required()->default(StatusRegulasi::Draf->value)->native(false),
                TextInput::make('tahun')->numeric()->required()->default(now()->year)->minValue(2000)->maxValue(2100),
                DatePicker::make('tanggal_ditetapkan')->native(false)->displayFormat('d M Y'),
                Select::make('komisi_id')->label('Komisi pengusul')->relationship('komisi', 'nama')->preload(),
                Select::make('sidang_id')->label('Sidang pengesahan')->relationship('sidang', 'judul')->searchable()->preload(),
                DateTimePicker::make('published_at')->label('Tampil publik sejak')->native(false)
                    ->helperText('Kosong = belum tampil di situs. Draf tidak pernah tampil.'),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with('komisi:id,singkatan')->withCount('versi'))
            ->defaultSort('updated_at', 'desc')
            ->columns([
                TextColumn::make('judul')->searchable()->wrap()->limit(80)->weight('medium')
                    ->description(fn (Regulasi $r) => $r->nomor),
                TextColumn::make('jenis')->badge()->color('gray'),
                TextColumn::make('status')->badge()->sortable(),
                TextColumn::make('komisi.singkatan')->label('Komisi')->placeholder('—'),
                TextColumn::make('versi_count')->label('Versi PDF')->badge()->color(fn ($state) => $state ? 'success' : 'danger'),
                TextColumn::make('tahun')->sortable(),
                TextColumn::make('published_at')->label('Publik')->dateTime('d M Y')->placeholder('Belum')->sortable(),
                TextColumn::make('jumlah_unduh')->label('Unduh')->numeric()->sortable()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('jenis')->options(JenisRegulasi::class),
                SelectFilter::make('status')->options(StatusRegulasi::class),
                SelectFilter::make('tahun')->options(fn () => Regulasi::query()->distinct()->orderByDesc('tahun')->pluck('tahun', 'tahun')->all()),
                TrashedFilter::make(),
            ])
            ->recordActions([
                Action::make('lihat')->label('Lihat')->icon(Heroicon::OutlinedArrowTopRightOnSquare)->color('gray')
                    ->url(fn (Regulasi $r) => route('regulasi.tampil', $r->slug), true)
                    ->visible(fn (Regulasi $r) => $r->published_at && $r->status !== StatusRegulasi::Draf),
                EditAction::make(),
            ])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make(), RestoreBulkAction::make()])]);
    }

    public static function getRelations(): array
    {
        return [VersiRelationManager::class, TerkaitRelationManager::class];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()->withoutGlobalScopes([SoftDeletingScope::class]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListRegulasi::route('/'),
            'create' => CreateRegulasi::route('/create'),
            'edit' => EditRegulasi::route('/{record}/edit'),
        ];
    }
}
