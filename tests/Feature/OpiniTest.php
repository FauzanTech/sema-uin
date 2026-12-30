<?php

use App\Enums\StatusOpini;
use App\Filament\Resources\Opini\Pages\EditOpini;
use App\Livewire\Opini\Index;
use App\Livewire\Opini\Kirim;
use App\Models\Opini;
use App\Models\User;
use App\Services\AnonymityHasher;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

beforeEach(function () {
    Storage::fake('dokumen');
    Storage::fake('public');
    RateLimiter::clear('opini:'.app(AnonymityHasher::class)->perangkat());
});

function isiOpini(array $ubah = [])
{
    $lw = Livewire::test(Kirim::class);
    foreach (array_merge([
        'form.penulis' => 'Rina Amalia',
        'form.keterangan_penulis' => 'Hukum Tata Negara',
        'form.kontak_penulis' => 'rina@kampus.ac.id',
        'form.judul' => 'Menimbang ulang jam malam kampus',
        'form.isi' => str_repeat('Kampus perlu ruang diskusi yang hidup. ', 12)."\n\n<script>alert(1)</script> Penutup.",
        'form.setuju' => true,
    ], $ubah) as $k => $v) {
        $lw->set($k, $v);
    }

    return $lw;
}

it('menyimpan kiriman sebagai menunggu dan belum tampil ke publik', function () {
    isiOpini()->call('kirim')->assertHasNoErrors()->assertSet('terkirim', true);

    $opini = Opini::query()->sole();
    expect($opini->status)->toBe(StatusOpini::Menunggu)
        ->and($opini->kategori)->toBeNull()
        ->and($opini->isi)->toContain('&lt;script&gt;')->not->toContain('<script>');

    $this->get('/opini')->assertOk()->assertDontSee($opini->judul);
    $this->get('/opini/'.$opini->slug)->assertNotFound();
});

it('menampilkan opini yang terbit tanpa membocorkan kontak penulis', function () {
    $opini = Opini::factory()->create(['kontak_penulis' => 'RAHASIA-0812']);

    $this->get('/opini/'.$opini->slug)->assertOk()->assertSee($opini->penulis)->assertDontSee('RAHASIA-0812');
    $this->get('/opini')->assertSee($opini->judul)->assertDontSee('RAHASIA-0812');
});

it('menerima naskah tanpa isi, menyimpannya di disk privat dengan nama acak', function () {
    isiOpini([
        'form.isi' => '',
        'form.naskah' => UploadedFile::fake()->create('naskah rina.pdf', 200, 'application/pdf'),
        'form.foto' => UploadedFile::fake()->image('rina.jpg', 600, 600),
    ])->call('kirim')->assertHasNoErrors();

    $opini = Opini::query()->sole();
    Storage::disk('dokumen')->assertExists($opini->naskah_path);
    Storage::disk('public')->assertExists($opini->foto_path);
    expect($opini->naskah_path)->not->toContain('rina')->and($opini->foto_path)->toEndWith('.webp');

    $this->get(route('admin.naskah', $opini->id))->assertRedirect();
    $this->actingAs(User::factory()->create())->get(route('admin.naskah', $opini->id))->assertOk();
});

it('menolak kiriman tanpa isi maupun naskah, berkas berbahaya, dan tanpa persetujuan', function () {
    isiOpini(['form.isi' => '', 'form.setuju' => false])->call('kirim')->assertHasErrors(['form.isi', 'form.setuju']);
    isiOpini(['form.naskah' => UploadedFile::fake()->create('jahat.php', 10, 'application/x-php')])->call('kirim')->assertHasErrors('form.naskah');

    expect(Opini::query()->count())->toBe(0);
});

it('membuang kiriman bot dan membatasi tiga kiriman per jam', function () {
    isiOpini(['situs_web' => 'spam'])->call('kirim')->assertSet('terkirim', true);
    expect(Opini::query()->count())->toBe(0);

    isiOpini()->call('kirim');
    isiOpini()->call('kirim');
    isiOpini()->call('kirim')->assertHasErrors('form');
    expect(Opini::query()->count())->toBe(2);
});

it('menyaring opini menurut kategori dan kata kunci', function () {
    Opini::factory()->create(['judul' => 'Tentang hukum acara', 'kategori' => 'Hukum']);
    Opini::factory()->create(['judul' => 'Tentang kantin', 'kategori' => 'Kampus']);

    Livewire::test(Index::class)->set('kategori', 'Hukum')->assertSee('Tentang hukum acara')->assertDontSee('Tentang kantin')
        ->set('kategori', '')->set('q', 'kantin')->assertSee('Tentang kantin')->assertDontSee('Tentang hukum acara');
});

it('menerbitkan opini lewat admin, dan mewajibkan isi', function () {
    $this->actingAs(User::factory()->create());
    $opini = Opini::factory()->menunggu()->create(['isi' => null]);

    Livewire::test(EditOpini::class, ['record' => $opini->getRouteKey()])
        ->fillForm(['status' => StatusOpini::Terbit->value])->call('save')->assertHasFormErrors(['isi'])
        ->fillForm(['isi' => '<p>Isi yang ditempel redaksi.</p>'])->call('save')->assertHasNoFormErrors();

    expect($opini->fresh()->published_at)->not->toBeNull();
    $this->get('/opini/'.$opini->slug)->assertOk()->assertSee('Isi yang ditempel redaksi.');
});
