<?php

namespace Database\Factories;

use App\Models\Anggota;
use App\Models\Fakultas;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Anggota>
 */
class AnggotaFactory extends Factory
{
    public function definition(): array
    {
        $nama = fake('id_ID')->firstName().' '.fake('id_ID')->lastName();

        return [
            'nama' => $nama,
            'slug' => Str::slug($nama).'-'.Str::lower(Str::random(4)),
            'fakultas_id' => Fakultas::factory(),
            'prodi' => fake()->randomElement([
                'Hukum Tata Negara', 'Pendidikan Agama Islam', 'Komunikasi dan Penyiaran Islam', 'Ekonomi Syariah',
                'Sistem Informasi', 'Psikologi', 'Bahasa dan Sastra Arab', 'Ilmu Al-Qur\'an dan Tafsir',
            ]),
            'angkatan' => fake()->numberBetween(now()->year - 4, now()->year - 1),
            'bio' => fake()->sentence(16),
        ];
    }
}
