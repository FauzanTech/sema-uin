<?php

use App\Livewire\Kontak;
use App\Livewire\Rekrutmen\Daftar;
use App\Models\Anggota;
use App\Models\Berita;
use App\Models\Fakultas;
use App\Models\Galeri;
use App\Models\Komisi;
use App\Models\PesanKontak;
use App\Models\Regulasi;
use App\Models\Rekrutmen;
use App\Models\Sidang;
use App\Services\AnonymityHasher;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

describe('dengan data seeder lengkap', function () {
    beforeEach(function () {
        Storage::fake('dokumen');
        Storage::fake('public');
        $this->seed(DatabaseSeeder::class);
    });

    // Model::shouldBeStrict aktif di test: lazy loading (N+1) atau atribut yang
    // tidak di-select akan melempar exception sehingga halaman gagal dirender.
    it('merender semua halaman publik tanpa N+1', function (string $url) {
        $this->get($url)->assertOk();
    })->with(['/', '/tentang', '/struktur', '/aspirasi', '/aspirasi/lacak', '/aspirasi/ditindaklanjuti', '/regulasi', '/sidang', '/sidang?tampilan=mendatang', '/sidang?tampilan=arsip', '/pengawasan', '/berita', '/rekrutmen', '/galeri', '/kontak']);

    it('merender halaman detail', function () {
        $this->get('/komisi/'.Komisi::query()->value('slug'))->assertOk();
        $this->get('/regulasi/'.Regulasi::query()->publik()->value('slug'))->assertOk();
        $this->get('/sidang/'.Sidang::query()->whereHas('notulensi')->value('slug'))->assertOk()->assertSee('Keputusan sidang');
        $this->get('/berita/'.Berita::query()->terbit()->value('slug'))->assertOk();
        $this->get('/galeri/'.Galeri::query()->value('slug'))->assertOk();
        $this->get('/rekrutmen/'.Rekrutmen::query()->buka()->value('slug').'/daftar')->assertOk();
    });

    it('menampilkan konten halaman Tentang dari admin', function () {
        $this->get('/tentang')->assertSeeText('Tiga fungsi, satu tujuan')->assertSeeText('Makna filosofi logo')->assertSee('Hijau Senat');
    });

    it('menyembunyikan berita draf', function () {
        $this->get('/berita')->assertDontSee('Draf: Rencana Reses Anggota');
        $this->get('/berita/draf-rencana-reses-anggota')->assertNotFound();
    });

    it('membuat sitemap berisi halaman publik', function () {
        $this->get('/sitemap.xml')->assertOk()
            ->assertHeader('content-type', 'application/xml; charset=UTF-8')
            ->assertSee(url('/regulasi/'.Regulasi::query()->publik()->value('slug')), false)
            ->assertDontSee('ASP-', false);
    });
});

it('menyanitasi HTML berita dari skrip', function () {
    $b = Berita::factory()->create(['isi' => '<p>Aman</p><script>alert("x")</script><img src=x onerror="alert(1)">']);

    $this->get('/berita/'.$b->slug)->assertOk()->assertSee('Aman')->assertDontSee('alert("x")', false)->assertDontSee('onerror', false);
});

it('mengirim pesan kontak dengan honeypot dan batas', function () {
    RateLimiter::clear('kontak:'.app(AnonymityHasher::class)->hash('127.0.0.1'));
    $isi = fn ($lw) => $lw->set('form.nama', 'Rina')->set('form.email', 'rina@kampus.ac.id')
        ->set('form.subjek', 'Permintaan notulensi')->set('form.pesan', 'Mohon informasi notulensi sidang pleno bulan lalu.');

    $isi(Livewire::test(Kontak::class))->call('kirim')->assertHasNoErrors()->assertSet('terkirim', true);
    $isi(Livewire::test(Kontak::class))->set('situs_web', 'spam')->call('kirim')->assertSet('terkirim', true);

    expect(PesanKontak::query()->count())->toBe(1);
});

it('mendaftarkan peserta rekrutmen lewat form multi-step', function () {
    RateLimiter::clear('rekrutmen:'.app(AnonymityHasher::class)->hash('127.0.0.1'));
    $rek = Rekrutmen::factory()->create();
    $komisi = Komisi::factory()->count(2)->create();
    $fak = Fakultas::factory()->create();

    $lw = Livewire::test(Daftar::class, ['rekrutmen' => $rek])
        ->call('lanjut')->assertHasErrors(['form.nama', 'form.nim'])
        ->set('form.nama', 'Ahmad Fauzi')->set('form.nim', '2201010099')->set('form.email', 'ahmad@kampus.ac.id')
        ->set('form.no_hp', '081234567890')->set('form.fakultas_id', $fak->id)->set('form.prodi', 'Hukum Tata Negara')->set('form.angkatan', now()->year - 1)
        ->call('lanjut')->assertHasNoErrors()->assertSet('langkah', 2)
        ->set('form.pilihan_komisi_1_id', $komisi[0]->id)
        ->set('form.motivasi', str_repeat('Saya ingin mengawal kebijakan kampus. ', 3))
        ->call('lanjut')->assertSet('langkah', 3)
        ->set('form.setuju', true)
        ->call('daftar')->assertHasNoErrors();

    expect($rek->pendaftar()->count())->toBe(1);
    $lw->assertSet('kodePendaftaran', $rek->pendaftar()->value('kode'));

    // NIM yang sama ditolak.
    Livewire::test(Daftar::class, ['rekrutmen' => $rek])
        ->set('form.nama', 'Ahmad Fauzi')->set('form.nim', '2201010099')->set('form.email', 'a@b.id')->set('form.no_hp', '081234567890')
        ->set('form.fakultas_id', $fak->id)->set('form.prodi', 'HTN')->set('form.angkatan', now()->year)
        ->set('form.pilihan_komisi_1_id', $komisi[0]->id)->set('form.motivasi', str_repeat('Motivasi yang cukup panjang. ', 3))
        ->set('form.setuju', true)->call('daftar')->assertHasErrors('nim');
});

it('menolak pendaftaran saat rekrutmen ditutup', function () {
    $rek = Rekrutmen::factory()->create(['buka_at' => now()->subMonth(), 'tutup_at' => now()->subDay()]);

    $this->get('/rekrutmen/'.$rek->slug.'/daftar')->assertOk()->assertSee('Pendaftaran sedang tidak dibuka');
});

describe('panggung pengurus', function () {
    beforeEach(function () {
        Storage::fake('public');
        $this->seed(DatabaseSeeder::class);
    });

    it('menampilkan panggung pengurus dengan perkenalan, isu, dan jejak jabatan', function () {
        $a = Anggota::query()->where('slug', 'muhammad-rizky-ramadhan')->firstOrFail();

        $this->get('/pengurus/'.$a->slug)->assertOk()
            ->assertSeeText('Halo, aku Rizky')
            ->assertSee($a->kutipan)
            ->assertSee('#'.$a->fokus[0])
            ->assertSee('Jejak di SEMA')
            ->assertSee('Ketua Komisi');
    });

    it('menautkan setiap pengurus dari halaman struktur dan beranda', function () {
        $slug = Anggota::query()->where('slug', 'annisa-fitriani')->value('slug');

        $this->get('/struktur')->assertOk()->assertSee(route('pengurus.tampil', $slug), false)->assertSee('Masuk panggung');
        $this->get('/')->assertOk()->assertSee(route('pengurus.tampil', $slug), false);
    });

    it('mengembalikan 404 untuk orang yang tidak pernah menjabat', function () {
        $a = Anggota::factory()->create();

        $this->get('/pengurus/'.$a->slug)->assertNotFound();
    });
});
