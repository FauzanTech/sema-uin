<?php

namespace Database\Factories;

use App\Enums\StatusAspirasi;
use App\Models\Aspirasi;
use App\Models\KategoriAspirasi;
use App\Services\KodeTiketGenerator;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Aspirasi>
 */
class AspirasiFactory extends Factory
{
    public function definition(): array
    {
        $contoh = fake()->randomElement(require database_path('data/aspirasi.php'));

        return [
            'kode_tiket' => app(KodeTiketGenerator::class)->acak(),
            'public_id' => (string) Str::ulid(),
            'kategori_id' => KategoriAspirasi::factory(),
            'judul' => $contoh['judul'],
            'isi' => $contoh['isi'],
            'is_anonim' => true,
            'status' => StatusAspirasi::Diterima,
            'is_publik' => false,
            'ringkasan_publik' => null,
            'status_changed_at' => now(),
        ];
    }

    /** Pengirim mencantumkan identitas. */
    public function teridentifikasi(): static
    {
        return $this->state(fn () => [
            'is_anonim' => false,
            'nama_pengirim' => fake('id_ID')->name(),
            'email_pengirim' => fake()->unique()->safeEmail(),
            'nim_pengirim' => (string) fake()->numerify('2#0#######'),
        ]);
    }

    /** Sudah ditindaklanjuti dan ditandai tampil di halaman publik. */
    public function publik(StatusAspirasi $status = StatusAspirasi::Ditindaklanjuti): static
    {
        return $this->state(fn (array $attr) => [
            'status' => $status,
            'is_publik' => true,
            'ringkasan_publik' => 'Ringkasan publik: '.$attr['judul'].'.',
        ]);
    }

    public function status(StatusAspirasi $status): static
    {
        return $this->state(fn () => ['status' => $status]);
    }
}
