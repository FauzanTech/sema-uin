<?php

use App\Actions\Regulasi\UnggahVersiRegulasi;
use App\Enums\JenisRegulasi;
use App\Enums\StatusRegulasi;
use App\Livewire\Regulasi\Arsip;
use App\Models\Regulasi;
use Database\Seeders\Support\ContohPdf;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

beforeEach(function () {
    Storage::fake('dokumen');
});

function regulasiDenganPdf(array $atribut = [], string $judulPdf = 'Naskah'): Regulasi
{
    $r = Regulasi::factory()->create($atribut);
    $path = 'regulasi/'.uniqid().'.pdf';
    Storage::disk('dokumen')->put($path, ContohPdf::buat($judulPdf, ['Pasal 1.']));
    app(UnggahVersiRegulasi::class)->handle($r, $path);

    return $r->fresh();
}

it('mencari berdasarkan judul dan ringkasan', function () {
    Regulasi::factory()->create(['judul' => 'Peraturan tentang Pemilihan Raya', 'ringkasan' => 'KPU Mahasiswa']);
    Regulasi::factory()->create(['judul' => 'Keputusan tentang Badan Kehormatan', 'ringkasan' => 'Anggota BK']);

    Livewire::test(Arsip::class)
        ->set('q', 'pemilihan')
        ->assertSee('Peraturan tentang Pemilihan Raya')
        ->assertDontSee('Keputusan tentang Badan Kehormatan')
        ->set('q', 'BK')
        ->assertSee('Keputusan tentang Badan Kehormatan');
});

it('memfilter jenis, status, dan tahun lewat query string', function () {
    Regulasi::factory()->create(['judul' => 'Peraturan A berlaku', 'jenis' => JenisRegulasi::Peraturan, 'status' => StatusRegulasi::Berlaku, 'tahun' => 2026]);
    Regulasi::factory()->create(['judul' => 'Peraturan B dicabut', 'jenis' => JenisRegulasi::Peraturan, 'status' => StatusRegulasi::Dicabut, 'tahun' => 2024]);
    Regulasi::factory()->create(['judul' => 'Keputusan C berlaku', 'jenis' => JenisRegulasi::Keputusan, 'status' => StatusRegulasi::Berlaku, 'tahun' => 2026]);

    $this->get('/regulasi?jenis=peraturan&status=berlaku')
        ->assertSee('Peraturan A berlaku')->assertDontSee('Peraturan B dicabut')->assertDontSee('Keputusan C berlaku');

    $this->get('/regulasi?tahun=2024')->assertSee('Peraturan B dicabut')->assertDontSee('Peraturan A berlaku');
});

it('menyembunyikan draf dari arsip, detail, dan unduhan', function () {
    $draf = regulasiDenganPdf(['judul' => 'Draf rahasia perlindungan pelapor']);
    $draf->update(['status' => StatusRegulasi::Draf, 'published_at' => null]);

    $this->get('/regulasi')->assertDontSee('Draf rahasia perlindungan pelapor');
    $this->get('/regulasi/'.$draf->slug)->assertNotFound();
    $this->get('/regulasi/'.$draf->slug.'/unduh')->assertNotFound();
});

it('menyajikan pratinjau inline dan unduhan PDF serta menghitung unduhan', function () {
    $r = regulasiDenganPdf();

    $this->get('/regulasi/'.$r->slug)->assertOk()->assertSee($r->judul)->assertSee('Unduh PDF');

    $pratinjau = $this->get('/regulasi/'.$r->slug.'/pratinjau')->assertOk()->assertHeader('content-type', 'application/pdf');
    expect($pratinjau->headers->get('content-disposition'))->toStartWith('inline');

    $unduh = $this->get('/regulasi/'.$r->slug.'/unduh')->assertOk();
    expect($unduh->headers->get('content-disposition'))->toStartWith('attachment');

    expect($r->fresh()->jumlah_unduh)->toBe(1);
});

it('menyimpan versi lama dan menandai satu versi terkini', function () {
    $r = regulasiDenganPdf();
    $path = 'regulasi/v2.pdf';
    Storage::disk('dokumen')->put($path, ContohPdf::buat('Perubahan', ['Pasal 2 baru.']));
    $v2 = app(UnggahVersiRegulasi::class)->handle($r, $path, 'Ubah pasal 2');

    expect($v2->nomor_versi)->toBe(2)
        ->and($r->versi()->where('is_terkini', true)->count())->toBe(1)
        ->and($v2->file_sha256)->toHaveLength(64)
        ->and($v2->jumlah_halaman)->toBe(1);

    $this->get('/regulasi/'.$r->slug.'/unduh/1')->assertOk();
    $this->get('/regulasi/'.$r->slug)->assertSee('Riwayat versi');
});

it('menolak file yang bukan PDF', function () {
    $r = Regulasi::factory()->create();
    Storage::disk('dokumen')->put('regulasi/palsu.pdf', 'bukan pdf');

    expect(fn () => app(UnggahVersiRegulasi::class)->handle($r, 'regulasi/palsu.pdf'))->toThrow(RuntimeException::class);
    Storage::disk('dokumen')->assertMissing('regulasi/palsu.pdf');
});
