<?php

namespace Database\Factories;

use App\Enums\JabatanAnggota;
use App\Models\Anggota;
use App\Models\Keanggotaan;
use App\Models\Periode;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Keanggotaan>
 */
class KeanggotaanFactory extends Factory
{
    public function definition(): array
    {
        return [
            'anggota_id' => Anggota::factory(),
            'periode_id' => Periode::factory(),
            'komisi_id' => null,
            'jabatan' => JabatanAnggota::Anggota,
            'urutan' => 0,
        ];
    }

    public function jabatan(JabatanAnggota $jabatan): static
    {
        return $this->state(fn () => ['jabatan' => $jabatan, 'urutan' => $jabatan->bobot()]);
    }
}
