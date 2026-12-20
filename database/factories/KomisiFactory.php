<?php

namespace Database\Factories;

use App\Models\Komisi;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Komisi>
 */
class KomisiFactory extends Factory
{
    public function definition(): array
    {
        $huruf = fake()->randomElement(range('A', 'H'));
        $bidang = fake()->randomElement(['Hukum & Regulasi', 'Pengawasan', 'Aspirasi & Advokasi', 'Keuangan']);

        return [
            'nama' => "Komisi {$huruf} ({$bidang})",
            'singkatan' => $huruf,
            'slug' => Str::slug("komisi-{$huruf}").'-'.Str::lower(Str::random(5)),
            'deskripsi' => fake()->sentence(14),
            'urutan' => ord($huruf) - 64,
        ];
    }
}
