<?php

namespace Database\Factories;

use App\Models\Periode;
use App\Models\Rekrutmen;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Rekrutmen>
 */
class RekrutmenFactory extends Factory
{
    public function definition(): array
    {
        return [
            'periode_id' => Periode::factory(),
            'judul' => 'Open Recruitment '.fake('id_ID')->words(3, true),
            'ringkasan' => fake('id_ID')->sentence(),
            'persyaratan' => ['Mahasiswa aktif', 'IPK minimal 3,00'],
            'buka_at' => now()->subDay(),
            'tutup_at' => now()->addWeek(),
        ];
    }
}
