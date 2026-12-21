<?php

use App\Actions\Aspirasi\UbahStatusAspirasi;
use App\Enums\StatusAspirasi;
use App\Filament\Resources\Aspirasi\AspirasiResource;
use App\Filament\Resources\Aspirasi\Pages\ViewAspirasi;
use App\Models\Aspirasi;
use App\Models\AspirasiLampiran;
use App\Models\KategoriAspirasi;
use App\Models\Komisi;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Spatie\Activitylog\Models\Activity;

beforeEach(function () {
    Filament::setCurrentPanel('admin');

    $this->komisiA = Komisi::factory()->create(['singkatan' => 'A']);
    $this->komisiB = Komisi::factory()->create(['singkatan' => 'B']);
    $kat = KategoriAspirasi::factory()->create(['komisi_default_id' => $this->komisiA->id]);

    $this->milikA = Aspirasi::factory()->create(['komisi_id' => $this->komisiA->id, 'kategori_id' => $kat->id, 'judul' => 'Aspirasi untuk Komisi A']);
    $this->milikB = Aspirasi::factory()->create(['komisi_id' => $this->komisiB->id, 'kategori_id' => $kat->id, 'judul' => 'Aspirasi untuk Komisi B']);

    $this->admin = User::factory()->create();
});

it('menampilkan semua aspirasi dari semua komisi untuk admin', function () {
    $this->actingAs($this->admin)->get(AspirasiResource::getUrl('index'))
        ->assertOk()->assertSee('Aspirasi untuk Komisi A')->assertSee('Aspirasi untuk Komisi B');

    $this->actingAs($this->admin)->get(AspirasiResource::getUrl('view', ['record' => $this->milikB]))->assertOk();
});

it('menyajikan lampiran hanya untuk admin yang login', function () {
    Storage::fake('dokumen');
    Storage::disk('dokumen')->put('aspirasi/x.pdf', '%PDF-1.4');
    $lampiran = AspirasiLampiran::create(['aspirasi_id' => $this->milikB->id, 'file_path' => 'aspirasi/x.pdf', 'mime' => 'application/pdf', 'size' => 8]);

    $this->get(route('admin.lampiran', $lampiran))->assertRedirect(route('filament.admin.auth.login'));
    $this->actingAs($this->admin)->get(route('admin.lampiran', $lampiran))->assertOk();

    $this->admin->update(['is_active' => false]);
    $this->actingAs($this->admin->fresh())->get(route('admin.lampiran', $lampiran))->assertForbidden();
});

it('mencatat perubahan status di riwayat publik dan audit log beserta pelakunya', function () {
    $this->actingAs($this->admin);

    Livewire::test(ViewAspirasi::class, ['record' => $this->milikA->getRouteKey()])
        ->callAction('ubahStatus', ['status' => StatusAspirasi::Dikaji->value, 'keterangan_publik' => 'Sedang kami pelajari.'])
        ->assertHasNoActionErrors();

    $a = $this->milikA->fresh();
    expect($a->status)->toBe(StatusAspirasi::Dikaji)
        ->and($a->riwayatStatus()->latest('id')->first()->keterangan_publik)->toBe('Sedang kami pelajari.');

    $log = Activity::query()->where('log_name', 'aspirasi')->where('subject_id', $a->id)->where('event', 'updated')->latest('id')->first();
    expect($log)->not->toBeNull()
        ->and($log->causer_id)->toBe($this->admin->id)
        ->and(json_encode($log->attribute_changes))->not->toContain('nama_pengirim')->not->toContain('isi');
});

it('memisahkan catatan internal dan balasan publik', function () {
    $this->actingAs($this->admin);

    Livewire::test(ViewAspirasi::class, ['record' => $this->milikA->getRouteKey()])
        ->callAction('tanggapi', ['tipe' => 'internal', 'isi' => 'Catatan untuk tim'])
        ->callAction('tanggapi', ['tipe' => 'publik', 'isi' => 'Balasan untuk pengirim']);

    expect($this->milikA->tanggapanPublik()->pluck('isi')->all())->toBe(['Balasan untuk pengirim'])
        ->and($this->milikA->tanggapan()->count())->toBe(2);
});

it('memindahkan aspirasi ke komisi lain', function () {
    $this->actingAs($this->admin);

    Livewire::test(ViewAspirasi::class, ['record' => $this->milikA->getRouteKey()])
        ->callAction('pindahKomisi', ['komisi_id' => $this->komisiB->id])
        ->assertHasNoActionErrors();

    expect($this->milikA->fresh()->komisi_id)->toBe($this->komisiB->id);
});

it('mewajibkan ringkasan publik saat aspirasi dipublikasikan', function () {
    $this->actingAs($this->admin);
    app(UbahStatusAspirasi::class)->handle($this->milikA, StatusAspirasi::Ditindaklanjuti);

    Livewire::test(ViewAspirasi::class, ['record' => $this->milikA->getRouteKey()])
        ->callAction('publikasi', ['is_publik' => true, 'ringkasan_publik' => ''])
        ->assertHasActionErrors(['ringkasan_publik']);

    Livewire::test(ViewAspirasi::class, ['record' => $this->milikA->getRouteKey()])
        ->callAction('publikasi', ['is_publik' => true, 'ringkasan_publik' => 'Ringkasan netral hasil tindak lanjut.'])
        ->assertHasNoActionErrors();

    $this->get('/aspirasi/ditindaklanjuti/'.$this->milikA->public_id)->assertOk()->assertSee('Ringkasan netral hasil tindak lanjut.');
});

it('melindungi audit log dari perubahan dan penghapusan', function () {
    $this->milikA->update(['status' => StatusAspirasi::Dikaji]);
    $log = Activity::query()->first();

    expect($this->admin->can('viewAny', Activity::class))->toBeTrue()
        ->and($this->admin->can('delete', $log))->toBeFalse()
        ->and($this->admin->can('update', $log))->toBeFalse();
});
