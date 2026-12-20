<?php

namespace Database\Factories;

use App\Enums\StatusAspirasi;
use App\Models\Aspirasi;
use App\Models\AspirasiRiwayatStatus;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AspirasiRiwayatStatus>
 */
class AspirasiRiwayatStatusFactory extends Factory
{
    public function definition(): array
    {
        return [
            'aspirasi_id' => Aspirasi::factory(),
            'status_dari' => null,
            'status_ke' => StatusAspirasi::Diterima,
            'keterangan_publik' => 'Aspirasi diterima dan menunggu pengkajian komisi.',
            'created_at' => now(),
        ];
    }
}
