<?php

namespace App\Livewire\Aspirasi;

use App\Models\Aspirasi;
use App\Services\AnonymityHasher;
use App\Services\KodeTiketGenerator;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;

/**
 * Lacak tiket. Kode tidak pernah masuk URL (berfungsi seperti kata sandi).
 * Dibatasi 10 percobaan/menit/perangkat agar kode tidak bisa ditebak massal.
 */
#[Layout('components.layouts.app')]
class Lacak extends Component
{
    public const BATAS_PER_MENIT = 10;

    public string $kode = '';

    #[Locked]
    public ?int $aspirasiId = null;

    public function lacak(AnonymityHasher $hasher): void
    {
        $this->aspirasiId = null;
        $kunci = 'lacak:'.$hasher->perangkat();

        if (RateLimiter::tooManyAttempts($kunci, self::BATAS_PER_MENIT)) {
            $this->addError('kode', 'Terlalu banyak percobaan. Tunggu '.RateLimiter::availableIn($kunci).' detik lalu coba lagi.');

            return;
        }

        RateLimiter::hit($kunci, 60);

        $this->kode = KodeTiketGenerator::normalisasi($this->kode);

        $this->validate(
            ['kode' => ['required', 'regex:/^ASP-\d{2}-[0-9A-HJKMNP-TV-Z]{6}$/']],
            ['kode.required' => 'Masukkan kode tiket.', 'kode.regex' => 'Format kode: ASP-26-XXXXXX (6 karakter terakhir huruf/angka).'],
        );

        $this->aspirasiId = Aspirasi::query()->where('kode_tiket', $this->kode)->value('id');

        if (! $this->aspirasiId) {
            $this->addError('kode', 'Kode tiket tidak ditemukan. Periksa kembali penulisannya.');
        }
    }

    public function ulang(): void
    {
        $this->reset();
    }

    #[Computed]
    public function aspirasi(): ?Aspirasi
    {
        return $this->aspirasiId
            ? Aspirasi::query()
                ->with(['kategori:id,nama', 'komisi:id,nama,singkatan', 'fakultas:id,nama,singkatan', 'riwayatStatus', 'tanggapanPublik'])
                ->find($this->aspirasiId)
            : null;
    }

    public function render()
    {
        return view('livewire.aspirasi.lacak')->layoutData([
            'title' => 'Lacak Tiket Aspirasi',
            'description' => 'Pantau perjalanan aspirasimu dengan kode tiket: dari diterima, dikaji, ditindaklanjuti, sampai selesai.',
        ]);
    }
}
