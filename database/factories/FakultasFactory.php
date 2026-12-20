<?php

namespace Database\Factories;

use App\Models\Fakultas;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Fakultas>
 */
class FakultasFactory extends Factory
{
    public function definition(): array
    {
        $nama = 'Fakultas '.fake()->randomElement([
            'Syariah dan Hukum', 'Tarbiyah dan Keguruan', 'Ushuluddin dan Filsafat', 'Dakwah dan Komunikasi',
            'Ekonomi dan Bisnis Islam', 'Adab dan Humaniora', 'Sains dan Teknologi', 'Psikologi', 'Ilmu Kesehatan',
        ]);

        return [
            'nama' => $nama,
            'singkatan' => Str::upper(Str::substr(Str::slug($nama, ''), 0, 4)),
            'slug' => Str::slug($nama).'-'.Str::lower(Str::random(5)),
        ];
    }
}
