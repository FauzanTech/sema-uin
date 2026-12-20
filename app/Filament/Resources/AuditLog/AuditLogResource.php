<?php

namespace App\Filament\Resources\AuditLog;

use BackedEnum;
use Filament\Actions\ViewAction;
use Filament\Infolists\Components\KeyValueEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Spatie\Activitylog\Models\Activity;
use UnitEnum;

/** Audit log (spatie/laravel-activitylog). Hanya baca. */
class AuditLogResource extends Resource
{
    protected static ?string $model = Activity::class;

    protected static ?string $slug = 'audit-log';

    protected static ?string $modelLabel = 'catatan audit';

    protected static ?string $pluralModelLabel = 'Audit Log';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShieldCheck;

    protected static string|UnitEnum|null $navigationGroup = 'Sistem';

    protected static ?int $navigationSort = 2;

    public static function infolist(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            TextEntry::make('created_at')->label('Waktu')->dateTime('d M Y, H.i.s'),
            TextEntry::make('causer.name')->label('Pelaku')->placeholder('Sistem / publik'),
            TextEntry::make('log_name')->label('Log')->badge(),
            TextEntry::make('event')->badge(),
            TextEntry::make('description')->label('Keterangan')->columnSpanFull(),
            TextEntry::make('subject_type')->label('Objek')->formatStateUsing(fn ($state, $record) => class_basename($state).' #'.$record->subject_id),
            KeyValueEntry::make('perubahan_baru')->label('Nilai baru')->columnSpanFull()
                ->state(fn (Activity $record) => collect(data_get($record->attribute_changes, 'attributes', []))->map(fn ($v) => is_scalar($v) || $v === null ? (string) $v : json_encode($v))->all()),
            KeyValueEntry::make('perubahan_lama')->label('Nilai lama')->columnSpanFull()
                ->state(fn (Activity $record) => collect(data_get($record->attribute_changes, 'old', []))->map(fn ($v) => is_scalar($v) || $v === null ? (string) $v : json_encode($v))->all()),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn ($query) => $query->with('causer'))
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('created_at')->label('Waktu')->dateTime('d M Y, H.i')->sortable(),
                TextColumn::make('log_name')->label('Log')->badge(),
                TextColumn::make('event')->badge()->color(fn ($state) => match ($state) {
                    'created' => 'success', 'deleted' => 'danger', default => 'gray'
                }),
                TextColumn::make('description')->label('Keterangan')->wrap()->searchable(),
                TextColumn::make('subject_type')->label('Objek')->formatStateUsing(fn ($state, $record) => class_basename((string) $state).' #'.$record->subject_id),
                TextColumn::make('causer.name')->label('Pelaku')->placeholder('Sistem / publik'),
            ])
            ->filters([
                SelectFilter::make('log_name')->label('Log')->options(['aspirasi' => 'Aspirasi', 'regulasi' => 'Regulasi', 'default' => 'Lainnya']),
                SelectFilter::make('event')->options(['created' => 'Dibuat', 'updated' => 'Diubah', 'deleted' => 'Dihapus', 'tanggapan' => 'Tanggapan']),
            ])
            ->recordActions([ViewAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ListAuditLog::route('/')];
    }
}
