<?php

namespace App\Filament\Resources\Aspirasi;

use App\Actions\Aspirasi\TambahTanggapan;
use App\Actions\Aspirasi\UbahStatusAspirasi;
use App\Enums\StatusAspirasi;
use App\Enums\TipeTanggapan;
use App\Filament\Resources\Aspirasi\Pages\ListAspirasi;
use App\Filament\Resources\Aspirasi\Pages\ViewAspirasi;
use App\Filament\Support\Akses;
use App\Models\Aspirasi;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\HtmlString;
use UnitEnum;

/**
 * Manajemen aspirasi. Admin Komisi hanya melihat aspirasi komisinya
 * (getEloquentQuery + AspirasiPolicy). Tidak ada form edit bebas: semua
 * perubahan lewat aksi (status, tanggapan, publikasi, pindah komisi) supaya
 * riwayat dan audit log selalu tercatat.
 */
class AspirasiResource extends Resource
{
    protected static ?string $model = Aspirasi::class;

    protected static ?string $slug = 'aspirasi';

    protected static ?string $modelLabel = 'aspirasi';

    protected static ?string $pluralModelLabel = 'Aspirasi';

    protected static ?string $recordTitleAttribute = 'judul';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMegaphone;

    protected static string|UnitEnum|null $navigationGroup = 'Aspirasi';

    protected static ?int $navigationSort = 1;

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();

        if (! Akses::lintasKomisi()) {
            $query->where('komisi_id', Akses::user()?->komisi_id ?? 0);
        }

        return $query;
    }

    public static function getNavigationBadge(): ?string
    {
        $n = static::getEloquentQuery()->where('status', StatusAspirasi::Diterima)->count();

        return $n ? (string) $n : null;
    }

    public static function getNavigationBadgeTooltip(): ?string
    {
        return 'Aspirasi baru yang belum dikaji';
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with(['kategori:id,nama', 'komisi:id,singkatan', 'fakultas:id,singkatan']))
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('kode_tiket')->label('Tiket')->fontFamily('mono')->copyable()->searchable()->toggleable(),
                TextColumn::make('judul')->searchable()->limit(60)->wrap()->weight('medium'),
                TextColumn::make('kategori.nama')->label('Kategori')->badge()->color('gray'),
                TextColumn::make('komisi.singkatan')->label('Komisi')->badge()->visible(fn () => Akses::lintasKomisi()),
                TextColumn::make('fakultas.singkatan')->label('Fakultas')->placeholder('—')->toggleable(),
                TextColumn::make('status')->badge()->sortable(),
                IconColumn::make('is_anonim')->label('Anonim')->boolean()->trueIcon(Heroicon::LockClosed)->falseIcon(Heroicon::User),
                IconColumn::make('is_publik')->label('Publik')->boolean(),
                TextColumn::make('created_at')->label('Masuk')->since()->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')->options(StatusAspirasi::class)->multiple(),
                SelectFilter::make('kategori_id')->label('Kategori')->relationship('kategori', 'nama'),
                SelectFilter::make('komisi_id')->label('Komisi')->relationship('komisi', 'nama')->visible(fn () => Akses::lintasKomisi()),
                TernaryFilter::make('is_publik')->label('Tampil publik'),
            ])
            ->recordActions([ViewAction::make()->label('Buka')])
            ->recordUrl(fn (Aspirasi $record) => static::getUrl('view', ['record' => $record]))
            ->emptyStateHeading('Belum ada aspirasi')
            ->emptyStateIcon(Heroicon::OutlinedInbox);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema->components([
            Grid::make(3)->columnSpanFull()->schema([
                Section::make('Isi aspirasi')->columnSpan(2)->schema([
                    TextEntry::make('judul')->weight('bold')->size('lg'),
                    TextEntry::make('isi')->prose()->formatStateUsing(fn (string $state) => nl2br(e($state)))->html(),
                    TextEntry::make('lampiran')->label('Lampiran')
                        ->state(fn (Aspirasi $record) => $record->lampiran->isEmpty() ? null : new HtmlString(
                            $record->lampiran->map(fn ($l, $i) => '<a class="text-primary-600 underline" target="_blank" href="'.e(route('admin.lampiran', $l)).'">Lampiran '.($i + 1).' ('.($l->isGambar() ? 'gambar' : 'PDF').', '.number_format($l->size / 1024).' KB)</a>')->implode('<br>')
                        ))
                        ->placeholder('Tidak ada lampiran'),
                ]),
                Section::make('Detail')->columnSpan(1)->schema([
                    TextEntry::make('kode_tiket')->fontFamily('mono')->copyable(),
                    TextEntry::make('status')->badge(),
                    TextEntry::make('kategori.nama')->label('Kategori'),
                    TextEntry::make('komisi.nama')->label('Komisi'),
                    TextEntry::make('fakultas.nama')->label('Fakultas')->placeholder('Tidak disebutkan'),
                    TextEntry::make('created_at')->label('Masuk')->dateTime('d M Y, H.i'),
                    IconEntry::make('is_publik')->label('Tampil di halaman publik')->boolean(),
                ]),
            ]),
            Section::make('Identitas pengirim')->columnSpanFull()
                ->description('Hanya terlihat oleh admin. Aspirasi anonim tidak menyimpan data ini sama sekali.')
                ->collapsible()
                ->columns(3)
                ->schema([
                    TextEntry::make('is_anonim')->label('Mode')->formatStateUsing(fn ($state) => $state ? 'Anonim' : 'Beridentitas'),
                    TextEntry::make('nama_pengirim')->label('Nama')->placeholder('—'),
                    TextEntry::make('nim_pengirim')->label('NIM')->placeholder('—'),
                    TextEntry::make('email_pengirim')->label('Email')->placeholder('—')->copyable(),
                ]),
            Section::make('Ringkasan publik')->columnSpanFull()
                ->description('Versi yang tampil di halaman "Aspirasi yang Ditindaklanjuti". Isi asli tidak pernah dipublikasikan.')
                ->schema([TextEntry::make('ringkasan_publik')->hiddenLabel()->placeholder('Belum ditulis.')]),
            Grid::make(2)->columnSpanFull()->schema([
                Section::make('Riwayat status')->schema([
                    RepeatableEntry::make('riwayatStatus')->hiddenLabel()->contained(false)->schema([
                        TextEntry::make('status_ke')->hiddenLabel()->badge(),
                        TextEntry::make('keterangan_publik')->hiddenLabel(),
                        TextEntry::make('created_at')->hiddenLabel()->dateTime('d M Y, H.i')->color('gray')->size('sm'),
                    ]),
                ]),
                Section::make('Tanggapan')->schema([
                    RepeatableEntry::make('tanggapan')->hiddenLabel()->contained(false)->placeholder('Belum ada tanggapan.')->schema([
                        TextEntry::make('tipe')->hiddenLabel()->badge(),
                        TextEntry::make('isi')->hiddenLabel(),
                        TextEntry::make('penulis.name')->hiddenLabel()->color('gray')->size('sm')
                            ->formatStateUsing(fn ($state, $record) => $state.' · '.$record->created_at->translatedFormat('d M Y, H.i')),
                    ]),
                ]),
            ]),
        ]);
    }

    /** Aksi dipakai di halaman View. */
    public static function aksi(): array
    {
        return [
            Action::make('ubahStatus')
                ->label('Ubah status')
                ->icon(Heroicon::OutlinedArrowPath)
                ->color('primary')
                ->authorize(fn (Aspirasi $record) => auth()->user()->can('update', $record))
                ->fillForm(fn (Aspirasi $record) => ['status' => $record->status])
                ->schema([
                    Select::make('status')->options(StatusAspirasi::class)->required()->live(),
                    Textarea::make('keterangan_publik')
                        ->label('Keterangan untuk timeline publik')
                        ->helperText('Terlihat oleh pengirim di halaman lacak tiket. Jangan cantumkan nama admin atau data pribadi.')
                        ->placeholder(fn (Get $get) => ($s = StatusAspirasi::tryFrom((string) ($get('status')?->value ?? $get('status')))) ? UbahStatusAspirasi::keteranganBawaan($s) : null)
                        ->rows(3)->maxLength(255),
                ])
                ->action(function (Aspirasi $record, array $data) {
                    $status = $data['status'] instanceof StatusAspirasi ? $data['status'] : StatusAspirasi::from($data['status']);
                    app(UbahStatusAspirasi::class)->handle($record, $status, $data['keterangan_publik'] ?? null, auth()->user());
                    Notification::make()->title('Status diperbarui menjadi '.$status->label())->success()->send();
                }),

            Action::make('tanggapi')
                ->label('Tambah tanggapan')
                ->icon(Heroicon::OutlinedChatBubbleLeftEllipsis)
                ->color('gray')
                ->authorize(fn (Aspirasi $record) => auth()->user()->can('update', $record))
                ->schema([
                    Select::make('tipe')->options(TipeTanggapan::class)->default(TipeTanggapan::Internal->value)->required()
                        ->helperText('Catatan internal hanya terlihat admin. Balasan publik terlihat oleh pengirim di halaman lacak tiket.'),
                    Textarea::make('isi')->required()->rows(5)->maxLength(2000),
                ])
                ->action(function (Aspirasi $record, array $data) {
                    $tipe = $data['tipe'] instanceof TipeTanggapan ? $data['tipe'] : TipeTanggapan::from($data['tipe']);
                    app(TambahTanggapan::class)->handle($record, $tipe, $data['isi'], auth()->user());
                    Notification::make()->title($tipe === TipeTanggapan::Publik ? 'Balasan publik ditambahkan' : 'Catatan internal ditambahkan')->success()->send();
                }),

            Action::make('publikasi')
                ->label('Atur publikasi')
                ->icon(Heroicon::OutlinedGlobeAlt)
                ->color('gray')
                ->authorize(fn (Aspirasi $record) => auth()->user()->can('update', $record))
                ->fillForm(fn (Aspirasi $record) => ['is_publik' => $record->is_publik, 'ringkasan_publik' => $record->ringkasan_publik])
                ->schema([
                    Toggle::make('is_publik')->label('Tampilkan di halaman publik')
                        ->helperText('Hanya aspirasi berstatus Ditindaklanjuti/Selesai yang benar-benar tampil.'),
                    Textarea::make('ringkasan_publik')->label('Ringkasan publik')->rows(5)->maxLength(1000)
                        ->requiredIf('is_publik', true)
                        ->helperText('Tulis ulang dengan bahasa netral: masalah, tindak lanjut, hasil. Hapus semua detail yang bisa mengungkap pengirim.'),
                ])
                ->action(function (Aspirasi $record, array $data) {
                    $record->update(['is_publik' => (bool) $data['is_publik'], 'ringkasan_publik' => $data['ringkasan_publik'] ?: null]);
                    Notification::make()->title('Pengaturan publikasi disimpan')->success()->send();
                }),

            Action::make('pindahKomisi')
                ->label('Pindah komisi')
                ->icon(Heroicon::OutlinedArrowsRightLeft)
                ->color('gray')
                ->authorize(fn (Aspirasi $record) => auth()->user()->can('pindahKomisi', $record))
                ->fillForm(fn (Aspirasi $record) => ['komisi_id' => $record->komisi_id])
                ->schema([Select::make('komisi_id')->label('Komisi')->relationship('komisi', 'nama')->required()])
                ->action(function (Aspirasi $record, array $data) {
                    $record->update(['komisi_id' => $data['komisi_id']]);
                    Notification::make()->title('Aspirasi dipindahkan')->success()->send();
                }),
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAspirasi::route('/'),
            'view' => ViewAspirasi::route('/{record}'),
        ];
    }
}
