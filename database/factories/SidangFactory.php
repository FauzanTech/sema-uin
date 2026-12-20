<?php

namespace Database\Factories;

use App\Enums\JenisSidang;
use App\Enums\StatusSidang;
use App\Models\Periode;
use App\Models\Sidang;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Sidang>
 */
class SidangFactory extends Factory
{
    public function definition(): array
    {
        $judul = fake()->randomElement([
            'Sidang Pleno Pembahasan Rancangan Peraturan', 'Rapat Dengar Pendapat dengan BEM',
            'Sidang Pleno Evaluasi Program Kerja', 'Rapat Komisi Pembahasan Aspirasi',
        ]);
        $mulai = fake()->dateTimeBetween('-5 months', '-1 week');

        return [
            'judul' => $judul,
            'slug' => Str::slug($judul).'-'.Str::lower(Str::random(5)),
            'jenis' => fake()->randomElement(JenisSidang::cases()),
            'periode_id' => Periode::factory(),
            'mulai_at' => $mulai,
            'selesai_at' => (clone $mulai)->modify('+3 hours'),
            'lokasi' => fake()->randomElement(['Aula Rektorat', 'Ruang Sidang SEMA', 'Gedung Student Center Lt. 2', 'Auditorium Utama']),
            'agenda' => fake()->sentence(12),
            'status' => StatusSidang::Selesai,
            'published_at' => $mulai,
        ];
    }

    public function mendatang(int $hari = 7): static
    {
        return $this->state(function () use ($hari) {
            $mulai = now()->addDays($hari)->setTime(13, 0);

            return [
                'mulai_at' => $mulai,
                'selesai_at' => $mulai->copy()->addHours(3),
                'status' => StatusSidang::Dijadwalkan,
                'published_at' => now()->subDay(),
            ];
        });
    }
}
