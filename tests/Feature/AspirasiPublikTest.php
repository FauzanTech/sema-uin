<?php

use App\Enums\StatusAspirasi;
use App\Enums\TipeTanggapan;
use App\Models\Aspirasi;
use App\Models\AspirasiTanggapan;

it('hanya menampilkan aspirasi yang ditandai publik', function () {
    $publik = Aspirasi::factory()->publik()->create(['judul' => 'Aspirasi yang boleh dilihat']);
    Aspirasi::factory()->status(StatusAspirasi::Ditindaklanjuti)->create(['judul' => 'Aspirasi yang belum disetujui publik']);
    Aspirasi::factory()->create(['judul' => 'Aspirasi baru masuk', 'is_publik' => true, 'ringkasan_publik' => 'x']);

    $this->get('/aspirasi/ditindaklanjuti')
        ->assertOk()
        ->assertSee('Aspirasi yang boleh dilihat')
        ->assertDontSee('Aspirasi yang belum disetujui publik')
        ->assertDontSee('Aspirasi baru masuk');

    $this->get('/aspirasi/ditindaklanjuti/'.$publik->public_id)->assertOk()->assertSee($publik->ringkasan_publik);
});

it('mengembalikan 404 untuk aspirasi non-publik meski public_id diketahui', function () {
    $privat = Aspirasi::factory()->status(StatusAspirasi::Dikaji)->create();

    $this->get('/aspirasi/ditindaklanjuti/'.$privat->public_id)->assertNotFound();
});

it('tidak pernah membocorkan isi asli, kode tiket, identitas, atau catatan internal', function () {
    $a = Aspirasi::factory()->teridentifikasi()->publik(StatusAspirasi::Selesai)->create(['isi' => 'ISI-ASLI-JANGAN-BOCOR']);
    AspirasiTanggapan::create(['aspirasi_id' => $a->id, 'tipe' => TipeTanggapan::Internal, 'isi' => 'CATATAN-INTERNAL']);
    AspirasiTanggapan::create(['aspirasi_id' => $a->id, 'tipe' => TipeTanggapan::Publik, 'isi' => 'Tanggapan untuk publik']);

    foreach (['/aspirasi/ditindaklanjuti', '/aspirasi/ditindaklanjuti/'.$a->public_id, '/sitemap.xml', '/'] as $url) {
        $this->get($url)->assertOk()
            ->assertDontSee('ISI-ASLI-JANGAN-BOCOR')
            ->assertDontSee($a->kode_tiket)
            ->assertDontSee($a->nama_pengirim)
            ->assertDontSee('CATATAN-INTERNAL');
    }

    $this->get('/aspirasi/ditindaklanjuti/'.$a->public_id)->assertSee('Tanggapan untuk publik');
});

it('memfilter berdasarkan status', function () {
    Aspirasi::factory()->publik(StatusAspirasi::Selesai)->create(['judul' => 'Sudah tuntas']);
    Aspirasi::factory()->publik(StatusAspirasi::Ditindaklanjuti)->create(['judul' => 'Masih dikawal']);

    $this->get('/aspirasi/ditindaklanjuti?status=selesai')->assertSee('Sudah tuntas')->assertDontSee('Masih dikawal');
});
