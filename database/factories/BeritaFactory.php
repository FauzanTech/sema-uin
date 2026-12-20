<?php

namespace Database\Factories;

use App\Enums\KategoriBerita;
use App\Enums\StatusBerita;
use App\Models\Berita;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Berita>
 */
class BeritaFactory extends Factory
{
    public function definition(): array
    {
        return [
            'judul' => 'SEMA '.fake('id_ID')->sentence(5),
            'kategori' => fake()->randomElement(KategoriBerita::cases()),
            'ringkasan' => fake('id_ID')->sentence(14),
            'isi' => '<p>'.fake('id_ID')->paragraph(5).'</p>',
            'status' => StatusBerita::Terbit,
            'published_at' => now()->subDays(fake()->numberBetween(1, 60)),
        ];
    }

    public function draf(): static
    {
        return $this->state(fn () => ['status' => StatusBerita::Draf, 'published_at' => null]);
    }
}
