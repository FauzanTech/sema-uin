<?php

namespace App\Filament\Resources\Rekrutmen\RelationManagers;

use App\Enums\StatusPendaftar;
use App\Models\Pendaftar;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;

class PendaftarRelationManager extends RelationManager
{
    protected static string $relationship = 'pendaftar';

    protected static ?string $title = 'Pendaftar';

    public function isReadOnly(): bool
    {
        return false;
    }

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('status')->options(StatusPendaftar::class)->required()->native(false),
            Textarea::make('catatan_panitia')->rows(3)->helperText('Internal, tidak terlihat pendaftar.'),
        ]);
    }

    public function infolist(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            TextEntry::make('kode')->fontFamily('mono'),
            TextEntry::make('status')->badge(),
            TextEntry::make('nama'), TextEntry::make('nim'),
            TextEntry::make('email')->copyable(), TextEntry::make('no_hp')->label('WhatsApp')->copyable(),
            TextEntry::make('fakultas.nama')->label('Fakultas'), TextEntry::make('prodi'),
            TextEntry::make('pilihan1.nama')->label('Pilihan 1'), TextEntry::make('pilihan2.nama')->label('Pilihan 2')->placeholder('—'),
            TextEntry::make('motivasi')->columnSpanFull(),
            TextEntry::make('pengalaman')->columnSpanFull()->placeholder('—'),
            TextEntry::make('catatan_panitia')->columnSpanFull()->placeholder('—'),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('nama')
            ->modifyQueryUsing(fn ($query) => $query->with(['fakultas:id,singkatan', 'pilihan1:id,singkatan']))
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('nama')->searchable()->weight('medium')->description(fn (Pendaftar $p) => $p->kode),
                TextColumn::make('nim')->searchable(),
                TextColumn::make('fakultas.singkatan')->label('Fak.'),
                TextColumn::make('pilihan1.singkatan')->label('Pilihan')->badge(),
                TextColumn::make('status')->badge(),
                TextColumn::make('created_at')->label('Daftar')->since(),
            ])
            ->filters([SelectFilter::make('status')->options(StatusPendaftar::class)])
            ->recordActions([
                ViewAction::make(),
                Action::make('cv')->label('CV')->icon(Heroicon::OutlinedDocument)->color('gray')
                    ->url(fn (Pendaftar $p) => route('admin.cv', $p), true)->visible(fn (Pendaftar $p) => (bool) $p->cv_path),
                EditAction::make()->label('Seleksi'),
            ])
            ->toolbarActions([
                BulkAction::make('ubahStatus')->label('Ubah status')->icon(Heroicon::OutlinedCheckBadge)
                    ->schema([Select::make('status')->options(StatusPendaftar::class)->required()])
                    ->action(fn (Collection $records, array $data) => $records->each->update(['status' => $data['status']]))
                    ->deselectRecordsAfterCompletion(),
            ]);
    }
}
