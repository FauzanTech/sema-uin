<?php

use App\Enums\JabatanAnggota;
use App\Enums\StatusAspirasi;
use App\Enums\StatusSidang;
use App\Livewire\Beranda\Statistik;
use App\Models\Anggota;
use App\Models\Aspirasi;
use App\Models\Keanggotaan;
use App\Models\Komisi;
use App\Models\Periode;
use App\Models\Regulasi;
use App\Models\Sidang;
use App\Services\StatistikService;
use Database\Seeders\DatabaseSeeder;
use Livewire\Livewire;

it('tetap tampil tanpa data sama sekali', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('Data pengurus belum tersedia')
        ->assertSee('Belum ada aspirasi yang dipublikasikan');
});

it('tampil dengan seluruh data seeder tanpa lazy loading (N+1)', function () {
    // Model::shouldBeStrict aktif di test, jadi lazy loading akan melempar exception.
    $this->seed(DatabaseSeeder::class);

    $this->get('/')
        ->assertOk()
        ->assertSee('Muhammad Rizky Ramadhan')
        ->assertSee('Kenali Pengurus')
        ->assertSee('Hukum &amp; Regulasi', false);
});

describe('pengurus', function () {
    beforeEach(function () {
        $this->periode = Periode::factory()->aktif()->create([
            'tema' => 'Mendengar, Mengawal, Membuktikan',
            'sambutan_ketua' => "Paragraf pertama sambutan.\n\nParagraf kedua sambutan.",
        ]);
    });

    it('menampilkan pimpinan, sambutan ketua, dan tema periode', function () {
        $ketua = Keanggotaan::factory()->jabatan(JabatanAnggota::Ketua)
            ->for($this->periode)
            ->for(Anggota::factory()->state(['nama' => 'Nurul Aisyah Putri', 'kutipan' => 'Kutipan singkat ketua.']))
            ->create();

        $this->get('/')
            ->assertSee('Nurul Aisyah Putri')
            ->assertSee('Kutipan singkat ketua.')
            ->assertSee('Paragraf kedua sambutan.')
            ->assertSee('Mendengar, Mengawal, Membuktikan')
            ->assertSee('Ketua Senat Mahasiswa');
    });

    it('menampilkan ketua dan jumlah anggota tiap komisi pada periode aktif', function () {
        $komisi = Komisi::factory()->create(['nama' => 'Komisi B (Pengawasan)', 'singkatan' => 'B']);
        Keanggotaan::factory()->jabatan(JabatanAnggota::Ketua)->for($this->periode)->create();
        Keanggotaan::factory()->jabatan(JabatanAnggota::KetuaKomisi)->for($this->periode)->for($komisi)
            ->for(Anggota::factory()->state(['nama' => 'Annisa Fitriani']))->create();
        Keanggotaan::factory()->count(2)->for($this->periode)->for($komisi)->create();

        // Anggota periode lain tidak ikut dihitung.
        Keanggotaan::factory()->for(Periode::factory())->for($komisi)->create();

        $this->get('/')
            ->assertSee('Annisa Fitriani')
            ->assertSee('Ketua Komisi B')
            ->assertSee('3 anggota');
    });

    it('memakai mozaik inisial bila foto bersama belum ada', function () {
        Keanggotaan::factory()->jabatan(JabatanAnggota::Ketua)->for($this->periode)
            ->for(Anggota::factory()->state(['nama' => 'Siti Khadijah']))->create();

        $this->get('/')
            ->assertDontSee('class="duotone', false)
            ->assertSee('SK');
    });

    it('menampilkan foto bersama beserta alt text bila tersedia', function () {
        $this->periode->update([
            'foto_bersama_path' => 'periode/foto.webp',
            'foto_bersama_caption' => 'Pengurus seusai pelantikan.',
        ]);

        $this->get('/')
            ->assertSee('periode/foto.webp')
            ->assertSee('alt="Pengurus seusai pelantikan."', false)
            ->assertDontSee('segera hadir');
    });
});

describe('aspirasi', function () {
    it('hanya menampilkan ringkasan publik, tidak pernah isi asli atau kode tiket', function () {
        $publik = Aspirasi::factory()->publik()->create([
            'judul' => 'Wi-Fi perpustakaan terputus',
            'isi' => 'ISI ASLI RAHASIA',
            'ringkasan_publik' => 'Titik akses tambahan telah dipasang.',
        ]);

        $this->get('/')
            ->assertSee('Wi-Fi perpustakaan terputus')
            ->assertSee('Titik akses tambahan telah dipasang.')
            ->assertSee($publik->public_id)
            ->assertDontSee('ISI ASLI RAHASIA')
            ->assertDontSee($publik->kode_tiket);
    });

    it('menyembunyikan aspirasi yang belum ditandai publik atau belum ditindaklanjuti', function () {
        Aspirasi::factory()->create(['judul' => 'Belum publik', 'status' => StatusAspirasi::Ditindaklanjuti]);
        Aspirasi::factory()->create([
            'judul' => 'Masih dikaji', 'status' => StatusAspirasi::Dikaji,
            'is_publik' => true, 'ringkasan_publik' => 'x',
        ]);

        $this->get('/')
            ->assertDontSee('Belum publik')
            ->assertDontSee('Masih dikaji');
    });

    it('membuang identitas pengirim anonim saat disimpan', function () {
        $aspirasi = Aspirasi::factory()->create([
            'is_anonim' => true,
            'nama_pengirim' => 'Budi',
            'email_pengirim' => 'budi@example.com',
            'nim_pengirim' => '2210001',
        ]);

        expect($aspirasi->fresh())
            ->nama_pengirim->toBeNull()
            ->email_pengirim->toBeNull()
            ->nim_pengirim->toBeNull();
    });
});

describe('regulasi & agenda', function () {
    it('tidak menampilkan regulasi draf', function () {
        Regulasi::factory()->create(['judul' => 'Peraturan yang sudah berlaku']);
        Regulasi::factory()->draf()->create(['judul' => 'Draf internal rahasia']);

        $this->get('/')
            ->assertSee('Peraturan yang sudah berlaku')
            ->assertDontSee('Draf internal rahasia');
    });

    it('hanya menampilkan agenda sidang mendatang yang sudah diumumkan', function () {
        Sidang::factory()->mendatang(5)->create(['judul' => 'Sidang Pleno Mendatang']);
        Sidang::factory()->create(['judul' => 'Sidang yang sudah lewat']);
        Sidang::factory()->mendatang(8)->create(['judul' => 'Sidang belum diumumkan', 'published_at' => null]);
        Sidang::factory()->mendatang(9)->create(['judul' => 'Sidang ditunda', 'status' => StatusSidang::Ditunda]);

        $this->get('/')
            ->assertSee('Sidang Pleno Mendatang')
            ->assertDontSee('Sidang yang sudah lewat')
            ->assertDontSee('Sidang belum diumumkan')
            ->assertDontSee('Sidang ditunda');
    });
});

describe('statistik', function () {
    it('menghitung angka dalam rentang periode aktif', function () {
        $periode = Periode::factory()->aktif()->create();

        Aspirasi::factory()->count(3)->create();
        Aspirasi::factory()->count(2)->status(StatusAspirasi::Selesai)->create();
        Aspirasi::factory()->create(['created_at' => $periode->mulai->copy()->subYear()]); // di luar periode
        Regulasi::factory()->create(['tanggal_ditetapkan' => now()->subDays(3)]);
        Regulasi::factory()->draf()->create();
        Sidang::factory()->count(4)->for($periode)->create();
        Sidang::factory()->mendatang()->for($periode)->create();

        expect(app(StatistikService::class)->beranda($periode))->toBe([
            'aspirasi_masuk' => 5,
            'aspirasi_ditindaklanjuti' => 2,
            'regulasi_terbit' => 1,
            'sidang_digelar' => 4,
        ]);
    });

    it('merender komponen lazy dengan format angka Indonesia', function () {
        $periode = Periode::factory()->aktif()->create();
        Aspirasi::factory()->count(3)->create();

        Livewire::withoutLazyLoading()->test(Statistik::class, ['periodeId' => $periode->id])
            ->assertSee('Aspirasi masuk')
            ->assertSee('counter(3)', false)
            ->assertSee('Periode '.$periode->nama);
    });

    it('memuat statistik secara lazy di beranda', function () {
        Periode::factory()->aktif()->create();

        $this->get('/')->assertSee('Memuat statistik');
    });
});
