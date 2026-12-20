<?php

namespace App\Filament\Resources\Regulasi\RelationManagers;

use App\Actions\Regulasi\UnggahVersiRegulasi;
use App\Models\RegulasiVersi;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Arr;

/**
 * Versi PDF regulasi. Versi tidak bisa diedit atau dihapus dari panel:
 * jejak dokumen hukum harus utuh. Revisi = unggah versi baru.
 */
class VersiRelationManager extends RelationManager
{
    protected static string $relationship = 'versi';

    protected static ?string $title = 'Versi dokumen (PDF)';

    public function isReadOnly(): bool
    {
        return false;
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('nomor_versi')
            ->defaultSort('nomor_versi', 'desc')
            ->columns([
                TextColumn::make('nomor_versi')->label('Versi')->prefix('v'),
                IconColumn::make('is_terkini')->label('Terkini')->boolean(),
                TextColumn::make('catatan_perubahan')->label('Catatan')->wrap()->placeholder('—'),
                TextColumn::make('file_size')->label('Ukuran')->formatStateUsing(fn ($state, RegulasiVersi $r) => $r->ukuranTerbaca()),
                TextColumn::make('jumlah_halaman')->label('Hlm')->placeholder('?'),
                TextColumn::make('file_sha256')->label('SHA-256')->limit(12)->fontFamily('mono')->copyable()->tooltip('Sidik jari file untuk verifikasi keaslian'),
                TextColumn::make('created_at')->label('Diunggah')->dateTime('d M Y H.i'),
            ])
            ->headerActions([
                Action::make('unggah')
                    ->label('Unggah versi baru')
                    ->icon(Heroicon::OutlinedArrowUpTray)
                    ->authorize(fn () => auth()->user()->can('update', $this->getOwnerRecord()))
                    ->schema([
                        FileUpload::make('file')
                            ->label('Naskah PDF')
                            ->disk('dokumen')->directory('regulasi')->visibility('private')
                            ->acceptedFileTypes(['application/pdf'])
                            ->maxSize(config('sema.upload.pdf'))
                            ->required(),
                        Textarea::make('catatan')->label('Catatan perubahan')->rows(2)->maxLength(500)
                            ->placeholder('Mis. Perubahan Pasal 4 tentang pelaporan daring'),
                    ])
                    ->action(function (array $data) {
                        try {
                            app(UnggahVersiRegulasi::class)->handle($this->getOwnerRecord(), Arr::first(Arr::wrap($data['file'])), $data['catatan'] ?? null, auth()->user());
                            Notification::make()->title('Versi baru tersimpan dan dijadikan versi terkini')->success()->send();
                        } catch (\RuntimeException $e) {
                            Notification::make()->title($e->getMessage())->danger()->send();
                        }
                    }),
            ])
            ->recordActions([
                Action::make('buka')->label('Buka')->icon(Heroicon::OutlinedEye)->color('gray')
                    ->url(fn (RegulasiVersi $r) => route('admin.versi', $r), true),
            ]);
    }
}
