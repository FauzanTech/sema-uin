<?php

namespace Database\Factories;

use App\Models\KategoriAspirasi;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<KategoriAspirasi>
 */
class KategoriAspirasiFactory extends Factory
{
    public function definition(): array
    {
        $nama = fake()->randomElement(['Akademik', 'Fasilitas', 'UKT & Keuangan', 'Kemahasiswaan', 'Layanan', 'Lainnya']);

        return [
            'nama' => $nama,
            'slug' => Str::slug(str_replace('&', '', $nama)).'-'.Str::lower(Str::random(5)),
            'is_aktif' => true,
        ];
    }
}
