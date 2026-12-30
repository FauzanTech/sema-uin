<?php

use App\Enums\StatusAspirasi;
use App\Livewire\Aspirasi\Kirim;
use App\Models\Aspirasi;
use App\Models\Fakultas;
use App\Models\KategoriAspirasi;
use App\Models\Komisi;
use App\Services\AnonymityHasher;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

beforeEach(function () {
    Storage::fake('dokumen');
    RateLimiter::clear('aspirasi:'.app(AnonymityHasher::class)->hash('127.0.0.1'));
    $this->komisi = Komisi::factory()->create();
    $this->kategori = KategoriAspirasi::factory()->create(['komisi_default_id' => $this->komisi->id, 'is_aktif' => true]);
});

function isiForm($test, array $ubah = [])
{
    $data = array_merge([
        'form.kategori_id' => $test->kategori->id,
        'form.judul' => 'AC ruang kuliah Gedung B lantai 3 mati',
        'form.isi' => 'Sejak awal semester AC di ruang B3.2 tidak menyala sehingga perkuliahan siang sangat tidak nyaman.',
        'form.setuju' => true,
    ], $ubah);

    $lw = Livewire::test(Kirim::class);
    foreach ($data as $k => $v) {
        $lw->set($k, $v);
    }

    return $lw;
}

it('menampilkan halaman kotak aspirasi', function () {
    $this->get('/aspirasi')->assertOk()->assertSee('Aspirasimu tentang apa?')->assertSee($this->kategori->nama);
});

it('memvalidasi tiap langkah sebelum lanjut', function () {
    Livewire::test(Kirim::class)
        ->call('lanjut')
        ->assertHasErrors(['form.kategori_id' => 'required'])
        ->assertSet('langkah', 1)
        ->set('form.kategori_id', $this->kategori->id)
        ->call('lanjut')
        ->assertHasNoErrors()
        ->assertSet('langkah', 2)
        ->set('form.judul', 'pendek')
        ->assertHasErrors(['form.judul' => 'min']);
});

it('menyimpan aspirasi anonim, merutekan ke komisi, dan memberi kode tiket', function () {
    $lw = isiForm($this)->call('kirim')->assertHasNoErrors();

    $aspirasi = Aspirasi::query()->sole();
    $lw->assertSet('kodeTiket', $aspirasi->kode_tiket);

    expect($aspirasi->kode_tiket)->toMatch('/^ASP-\d{2}-[0-9A-HJKMNP-TV-Z]{6}$/')
        ->and($aspirasi->komisi_id)->toBe($this->komisi->id)
        ->and($aspirasi->status)->toBe(StatusAspirasi::Diterima)
        ->and($aspirasi->is_anonim)->toBeTrue()
        ->and($aspirasi->riwayatStatus()->count())->toBe(1);
});

it('membuang identitas bila anonim walaupun dikirim lewat request', function () {
    isiForm($this, [
        'form.is_anonim' => true,
        'form.nama_pengirim' => 'Budi Santoso',
        'form.nim_pengirim' => '2101010001',
        'form.email_pengirim' => 'budi@kampus.ac.id',
    ])->call('kirim');

    $a = Aspirasi::query()->sole();
    expect($a->nama_pengirim)->toBeNull()->and($a->nim_pengirim)->toBeNull()->and($a->email_pengirim)->toBeNull();
});

it('mewajibkan nama dan NIM bila tidak anonim', function () {
    isiForm($this, ['form.is_anonim' => false])->call('kirim')
        ->assertHasErrors(['form.nama_pengirim' => 'required', 'form.nim_pengirim' => 'required']);

    isiForm($this, ['form.is_anonim' => false, 'form.nama_pengirim' => 'Siti Aminah', 'form.nim_pengirim' => '2201020033', 'form.fakultas_id' => Fakultas::factory()->create()->id])
        ->call('kirim')->assertHasNoErrors();

    expect(Aspirasi::query()->sole()->nama_pengirim)->toBe('Siti Aminah');
});

it('tidak punya kolom IP atau user agent di tabel aspirasi', function () {
    $kolom = Schema::getColumnListing('aspirasi');

    expect($kolom)->not->toContain('ip')->not->toContain('ip_address')->not->toContain('ip_hash')->not->toContain('user_agent');
});

it('membuang kiriman bot lewat honeypot tanpa memberi tahu bot', function () {
    isiForm($this)->set('situs_web', 'https://spam.example')->call('kirim')
        ->assertHasNoErrors()
        ->assertNotSet('kodeTiket', null);

    expect(Aspirasi::query()->count())->toBe(0);
});

it('membatasi 3 kiriman per jam per perangkat', function () {
    foreach (range(1, Kirim::BATAS_PER_JAM) as $i) {
        isiForm($this, ['form.judul' => "Aspirasi percobaan nomor {$i} yang valid"])->call('kirim')->assertHasNoErrors();
    }

    isiForm($this)->call('kirim')->assertHasErrors('form');

    expect(Aspirasi::query()->count())->toBe(Kirim::BATAS_PER_JAM);
});

it('menyimpan lampiran gambar sebagai WebP tanpa nama asli di disk privat', function () {
    $foto = UploadedFile::fake()->image('foto_budi_santoso.jpg', 1200, 900);
    $pdf = UploadedFile::fake()->create('laporan.pdf', 100, 'application/pdf');

    isiForm($this, ['form.lampiran' => [$foto, $pdf]])->call('kirim')->assertHasNoErrors();

    $lampiran = Aspirasi::query()->sole()->lampiran;
    expect($lampiran)->toHaveCount(2)
        ->and($lampiran->pluck('mime')->all())->toContain('image/webp', 'application/pdf')
        ->and($lampiran->pluck('file_path')->implode(','))->not->toContain('budi');

    foreach ($lampiran as $l) {
        Storage::disk('dokumen')->assertExists($l->file_path);
    }
});

it('menolak lampiran selain gambar atau PDF', function () {
    isiForm($this, ['form.lampiran' => [UploadedFile::fake()->create('virus.exe', 10)]])
        ->call('kirim')->assertHasErrors('form.lampiran.0');
});

it('menyimpan nomor HP & angkatan hanya bila pengirim tidak anonim', function () {
    $kontak = ['form.nama_pengirim' => 'Budi', 'form.nim_pengirim' => '10200120001', 'form.no_hp_pengirim' => '081234567890', 'form.angkatan_pengirim' => now()->year - 1];

    isiForm($this, ['form.is_anonim' => false] + $kontak)->call('kirim')->assertHasNoErrors();
    expect(Aspirasi::query()->sole())->no_hp_pengirim->toBe('081234567890')->angkatan_pengirim->toBe(now()->year - 1);

    $anonim = Aspirasi::factory()->create(['is_anonim' => true, 'no_hp_pengirim' => '0812', 'angkatan_pengirim' => 2024])->fresh();
    expect($anonim)->no_hp_pengirim->toBeNull()->angkatan_pengirim->toBeNull();
});
