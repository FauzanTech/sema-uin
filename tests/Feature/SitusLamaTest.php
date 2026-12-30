<?php

use App\Models\Anggota;
use App\Models\Aspirasi;
use App\Models\Berita;
use App\Models\Keanggotaan;
use App\Models\Opini;
use App\Models\Regulasi;
use App\Models\RegulasiVersi;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Http::preventStrayRequests();
    Storage::fake('local');
    Storage::fake('public');
    Storage::fake('dokumen');
});

it('mengisi situs dengan data asli dan semua halaman utamanya terbuka', function () {
    $this->seed(DatabaseSeeder::class);

    expect(Berita::query()->count())->toBe(90)
        ->and(Opini::query()->terbit()->count())->toBe(129)
        ->and(Regulasi::query()->publik()->count())->toBe(21)
        ->and(Keanggotaan::query()->count())->toBe(17);

    foreach (['/', '/tentang', '/struktur', '/program', '/regulasi', '/berita', '/opini', '/aspirasi', '/aspirasi/ditindaklanjuti', '/sidang', '/pengawasan', '/rekrutmen', '/galeri', '/kontak', '/sitemap.xml'] as $url) {
        $this->get($url)->assertOk();
    }

    $this->get('/')->assertSee('Aqil Abdan Syakuran')->assertSee('Komisi Penyaluran Aspirasi');
    $this->get('/tentang')->assertDontSee('Wewenang');
});

it('mengimpor aspirasi sebagai anonim dan hanya menampilkan yang sudah ditanggapi', function () {
    $this->artisan('sema:impor --hanya=organisasi,aspirasi --tanpa-berkas')->assertSuccessful();

    expect(Aspirasi::query()->whereNotNull('nama_pengirim')->count())->toBe(0)
        ->and(Aspirasi::query()->publik()->count())->toBe(2);

    $this->get('/aspirasi/ditindaklanjuti')->assertDontSee('Transparansi penggunaan dana');
});

it('aman diulang: tidak menggandakan data dan tidak menimpa suntingan admin', function () {
    $this->artisan('sema:impor --tanpa-berkas')->assertSuccessful();
    Berita::query()->first()->update(['judul' => 'Judul suntingan admin']);

    $this->artisan('sema:impor --tanpa-berkas')->assertSuccessful();

    expect(Berita::query()->count())->toBe(90)
        ->and(Aspirasi::query()->count())->toBe(4)
        ->and(Berita::query()->where('judul', 'Judul suntingan admin')->exists())->toBeTrue();
});

it('melengkapi foto & PDF yang belum ada, dan melaporkan berkas yang gagal', function () {
    $gambar = UploadedFile::fake()->image('a.jpg', 300, 400); // disimpan di variabel agar berkas sementaranya tidak terhapus
    $foto = file_get_contents($gambar->getRealPath());
    Http::fake([
        '*Husairi.jpg' => Http::response('', 404),
        '*.pdf' => Http::response("%PDF-1.4\n/Type /Page\n%%EOF"),
        '*' => Http::response($foto),
    ]);

    $this->artisan('sema:impor --hanya=organisasi')->expectsOutputToContain('Husairi.jpg')->assertFailed();
    expect(Anggota::query()->where('slug', 'aqil-abdan-syakuran')->sole()->foto_path)->toEndWith('.webp')
        ->and(Anggota::query()->where('slug', 'husairi')->sole()->foto_path)->toBeNull();

    $this->artisan('sema:impor --hanya=dokumen')->assertSuccessful();
    $this->artisan('sema:impor --hanya=dokumen')->assertSuccessful();
    expect(RegulasiVersi::query()->count())->toBe(21);
});

it('mengalihkan alamat situs WordPress lama ke halaman barunya', function () {
    $berita = Berita::factory()->create();
    $draf = Berita::factory()->create(['published_at' => null, 'status' => 'draf']);
    $dokumen = Regulasi::factory()->create();

    foreach (['/organisasi' => '/tentang', '/pengurus' => '/struktur', '/law-tracking' => '/regulasi', '/kirim-aspirasi' => '/aspirasi', '/bank-aspirasi' => '/aspirasi/ditindaklanjuti', '/rubrik-opini' => '/opini', '/kirim-opini' => '/opini/kirim'] as $lama => $baru) {
        $this->get($lama)->assertStatus(301)->assertRedirect($baru);
    }

    $this->get('/'.$berita->slug)->assertStatus(301)->assertRedirect('/berita/'.$berita->slug);
    $this->get('/law-track/'.$dokumen->slug)->assertStatus(301)->assertRedirect('/regulasi/'.$dokumen->slug);
    $this->get('/'.$draf->slug)->assertNotFound();
    $this->get('/alamat-tidak-ada')->assertNotFound();
    $this->get('/up')->assertOk();
    $this->get('/admin/login')->assertOk();
});
