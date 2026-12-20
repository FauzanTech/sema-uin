<?php

namespace Database\Factories;

use App\Models\Periode;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Periode>
 */
class PeriodeFactory extends Factory
{
    public function definition(): array
    {
        $tahun = fake()->numberBetween(2015, 2024);

        return [
            'nama' => $tahun.'/'.($tahun + 1),
            'slug' => $tahun.'-'.($tahun + 1).'-'.fake()->unique()->numberBetween(100, 999999),
            'tema' => fake()->randomElement(['Mengawal dengan Integritas', 'Bersuara, Bergerak, Berdampak', 'Legislasi yang Mendengar']),
            'mulai' => "{$tahun}-03-01",
            'selesai' => ($tahun + 1).'-02-28',
            'is_aktif' => false,
            'sambutan_ketua' => fake()->paragraph(3),
        ];
    }

    public function aktif(): static
    {
        return $this->state(fn () => [
            'nama' => now()->subMonths(2)->year.'/'.(now()->subMonths(2)->year + 1),
            'mulai' => now()->subMonths(6)->toDateString(),
            'selesai' => now()->addMonths(6)->toDateString(),
            'is_aktif' => true,
        ]);
    }
}
