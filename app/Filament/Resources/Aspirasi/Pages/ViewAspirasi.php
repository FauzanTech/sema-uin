<?php

namespace App\Filament\Resources\Aspirasi\Pages;

use App\Filament\Resources\Aspirasi\AspirasiResource;
use Filament\Resources\Pages\ViewRecord;
use Illuminate\Database\Eloquent\Model;

class ViewAspirasi extends ViewRecord
{
    protected static string $resource = AspirasiResource::class;

    protected function resolveRecord(int|string $key): Model
    {
        $record = parent::resolveRecord($key);
        $record->load(['kategori', 'komisi', 'fakultas', 'lampiran', 'riwayatStatus', 'tanggapan.penulis:id,name']);

        return $record;
    }

    protected function getHeaderActions(): array
    {
        return AspirasiResource::aksi();
    }
}
