<?php

namespace Database\Factories;

use App\Enums\StatusOpini;
use App\Models\Opini;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Opini>
 */
class OpiniFactory extends Factory
{
    public function definition(): array
    {
        return [
            'judul' => 'Opini '.fake('id_ID')->sentence(6),
            'penulis' => fake('id_ID')->name(),
            'keterangan_penulis' => 'Mahasiswa Hukum Tata Negara',
            'kategori' => fake()->randomElement(Opini::KATEGORI),
            'ringkasan' => fake('id_ID')->sentence(14),
            'isi' => '<p>'.fake('id_ID')->paragraph(6).'</p>',
            'status' => StatusOpini::Terbit,
            'published_at' => now()->subDays(fake()->numberBetween(1, 60)),
        ];
    }

    public function menunggu(): static
    {
        return $this->state(fn () => ['status' => StatusOpini::Menunggu, 'published_at' => null]);
    }
}
