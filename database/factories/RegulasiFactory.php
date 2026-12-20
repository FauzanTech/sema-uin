<?php

namespace Database\Factories;

use App\Enums\JenisRegulasi;
use App\Enums\StatusRegulasi;
use App\Models\Regulasi;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Regulasi>
 */
class RegulasiFactory extends Factory
{
    public function definition(): array
    {
        $contoh = fake()->randomElement(require database_path('data/regulasi.php'));
        $jenis = JenisRegulasi::from($contoh['jenis']);
        $tanggal = fake()->dateTimeBetween('-5 months', '-1 day');
        $tahun = (int) $tanggal->format('Y');
        $nomor = fake()->numberBetween(1, 20);
        $bulanRomawi = ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'][(int) $tanggal->format('n') - 1];

        return [
            'jenis' => $jenis,
            'nomor' => sprintf('%02d/%s/SEMA/%s/%d', $nomor, $jenis->kode(), $bulanRomawi, $tahun),
            'tahun' => $tahun,
            'judul' => $jenis->label().' Senat Mahasiswa tentang '.$contoh['judul'],
            'slug' => Str::slug($jenis->label().' '.$contoh['judul'].' '.$tahun).'-'.Str::lower(Str::random(4)),
            'ringkasan' => $contoh['ringkasan'],
            'status' => StatusRegulasi::Berlaku,
            'tanggal_ditetapkan' => $tanggal,
            'published_at' => $tanggal,
        ];
    }

    public function draf(): static
    {
        return $this->state(fn () => [
            'status' => StatusRegulasi::Draf,
            'nomor' => null,
            'tanggal_ditetapkan' => null,
            'published_at' => null,
        ]);
    }
}
