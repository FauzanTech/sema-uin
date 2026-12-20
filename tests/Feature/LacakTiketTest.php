<?php

use App\Enums\StatusAspirasi;
use App\Enums\TipeTanggapan;
use App\Livewire\Aspirasi\Lacak;
use App\Models\Aspirasi;
use App\Models\AspirasiRiwayatStatus;
use App\Models\AspirasiTanggapan;
use App\Services\AnonymityHasher;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Livewire;

beforeEach(function () {
    RateLimiter::clear('lacak:'.app(AnonymityHasher::class)->hash('127.0.0.1'));

    $this->aspirasi = Aspirasi::factory()->status(StatusAspirasi::Dikaji)->create(['kode_tiket' => 'ASP-26-7K4Q90']);
    AspirasiRiwayatStatus::factory()->create(['aspirasi_id' => $this->aspirasi->id, 'status_ke' => StatusAspirasi::Diterima, 'keterangan_publik' => 'Diteruskan ke komisi.']);
    AspirasiRiwayatStatus::factory()->create(['aspirasi_id' => $this->aspirasi->id, 'status_dari' => StatusAspirasi::Diterima, 'status_ke' => StatusAspirasi::Dikaji, 'keterangan_publik' => 'Komisi menghimpun data.']);
    AspirasiTanggapan::create(['aspirasi_id' => $this->aspirasi->id, 'tipe' => TipeTanggapan::Publik, 'isi' => 'Balasan resmi untuk pengirim.']);
    AspirasiTanggapan::create(['aspirasi_id' => $this->aspirasi->id, 'tipe' => TipeTanggapan::Internal, 'isi' => 'RAHASIA: catatan internal komisi.']);
});

it('menampilkan timeline dan hanya tanggapan publik untuk kode yang benar', function () {
    Livewire::test(Lacak::class)
        ->set('kode', 'ASP-26-7K4Q90')
        ->call('lacak')
        ->assertHasNoErrors()
        ->assertSee($this->aspirasi->judul)
        ->assertSee('Komisi menghimpun data.')
        ->assertSee('Balasan resmi untuk pengirim.')
        ->assertDontSee('RAHASIA');
});

it('menormalisasi input: huruf kecil, spasi, dan O dibaca 0', function () {
    Livewire::test(Lacak::class)->set('kode', ' asp-26-7k4q9o ')->call('lacak')
        ->assertHasNoErrors()->assertSet('kode', 'ASP-26-7K4Q90')->assertSee($this->aspirasi->judul);
});

it('memberi pesan jelas untuk kode yang salah', function () {
    Livewire::test(Lacak::class)->set('kode', 'ASP-26-AAAAAA')->call('lacak')->assertHasErrors('kode');
    Livewire::test(Lacak::class)->set('kode', 'kode-ngawur')->call('lacak')->assertHasErrors(['kode' => 'regex']);
});

it('membatasi percobaan lacak agar kode tidak bisa ditebak massal', function () {
    $lw = Livewire::test(Lacak::class);
    foreach (range(1, Lacak::BATAS_PER_MENIT) as $i) {
        $lw->set('kode', 'ASP-26-AAAAA'.($i % 10))->call('lacak');
    }

    $lw->set('kode', 'ASP-26-7K4Q90')->call('lacak')->assertHasErrors('kode')->assertDontSee($this->aspirasi->judul);
});

it('tidak menaruh kode tiket di URL halaman lacak', function () {
    $this->get('/aspirasi/lacak?kode=ASP-26-7K4Q90')->assertOk()->assertDontSee($this->aspirasi->judul);
});
