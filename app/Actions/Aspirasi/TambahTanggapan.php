<?php

namespace App\Actions\Aspirasi;

use App\Enums\TipeTanggapan;
use App\Models\Aspirasi;
use App\Models\AspirasiTanggapan;
use App\Models\User;

class TambahTanggapan
{
    public function handle(Aspirasi $aspirasi, TipeTanggapan $tipe, string $isi, ?User $oleh = null): AspirasiTanggapan
    {
        $tanggapan = AspirasiTanggapan::create([
            'aspirasi_id' => $aspirasi->id,
            'user_id' => $oleh?->id,
            'tipe' => $tipe,
            'isi' => trim(strip_tags($isi)),
        ]);

        activity('aspirasi')
            ->performedOn($aspirasi)
            ->causedBy($oleh)
            ->event('tanggapan')
            ->withProperties(['tipe' => $tipe->value])
            ->log($tipe === TipeTanggapan::Publik ? 'Menambahkan balasan publik' : 'Menambahkan catatan internal');

        return $tanggapan;
    }
}
