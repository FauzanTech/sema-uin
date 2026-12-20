<?php

namespace App\Filament\Resources\Regulasi\Pages;

use App\Filament\Resources\Regulasi\RegulasiResource;
use Filament\Resources\Pages\CreateRecord;

class CreateRegulasi extends CreateRecord
{
    protected static string $resource = RegulasiResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['created_by'] = auth()->id();

        return $data;
    }

    /** Setelah dibuat, langsung ke halaman edit agar admin bisa mengunggah PDF di tab Versi. */
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('edit', ['record' => $this->getRecord()]);
    }

    protected function getCreatedNotificationTitle(): ?string
    {
        return 'Regulasi dibuat. Unggah naskah PDF di bagian "Versi dokumen".';
    }
}
