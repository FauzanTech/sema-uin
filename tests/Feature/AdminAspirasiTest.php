<?php

use App\Actions\Aspirasi\UbahStatusAspirasi;
use App\Enums\Role;
use App\Enums\StatusAspirasi;
use App\Filament\Resources\Aspirasi\AspirasiResource;
use App\Filament\Resources\Aspirasi\Pages\ViewAspirasi;
use App\Models\Aspirasi;
use App\Models\AspirasiLampiran;
use App\Models\KategoriAspirasi;
use App\Models\Komisi;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Filament\Facades\Filament;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Spatie\Activitylog\Models\Activity;

beforeEach(function () {
    $this->seed(RoleSeeder::class);
    Filament::setCurrentPanel('admin');

    $this->komisiA = Komisi::factory()->create(['singkatan' => 'A']);
    $this->komisiB = Komisi::factory()->create(['singkatan' => 'B']);
    $kat = KategoriAspirasi::factory()->create(['komisi_default_id' => $this->komisiA->id]);

    $this->milikA = Aspirasi::factory()->create(['komisi_id' => $this->komisiA->id, 'kategori_id' => $kat->id, 'judul' => 'Aspirasi untuk Komisi A']);
    $this->milikB = Aspirasi::factory()->create(['komisi_id' => $this->komisiB->id, 'kategori_id' => $kat->id, 'judul' => 'Aspirasi untuk Komisi B']);

    $this->adminA = User::factory()->create(['komisi_id' => $this->komisiA->id]);
    $this->adminA->assignRole(Role::AdminKomisi->value);
});

it('hanya menampilkan aspirasi komisinya di tabel Admin Komisi', function () {
    $this->actingAs($this->adminA)->get(AspirasiResource::getUrl('index'))
        ->assertOk()->assertSee('Aspirasi untuk Komisi A')->assertDontSee('Aspirasi untuk Komisi B');
});

it('mencegah Admin Komisi membuka aspirasi komisi lain lewat URL langsung', function () {
    $this->actingAs($this->adminA)->get(AspirasiResource::getUrl('view', ['record' => $this->milikB]))->assertNotFound();
    $this->actingAs($this->adminA)->get(AspirasiResource::getUrl('view', ['record' => $this->milikA]))->assertOk();

    expect($this->adminA->can('view', $this->milikB))->toBeFalse()
        ->and($this->adminA->can('update', $this->milikB))->toBeFalse()
        ->and($this->adminA->can('pindahKomisi', $this->milikA))->toBeFalse();
});

it('mencegah Admin Komisi membuka lampiran aspirasi komisi lain', function () {
    Storage::fake('dokumen');
    Storage::disk('dokumen')->put('aspirasi/x.pdf', '%PDF-1.4');
    $lampiran = AspirasiLampiran::create(['aspirasi_id' => $this->milikB->id, 'file_path' => 'aspirasi/x.pdf', 'mime' => 'application/pdf', 'size' => 8]);

    $this->actingAs($this->adminA)->get(route('admin.lampiran', $lampiran))->assertForbidden();
    $this->get(route('admin.lampiran', $lampiran))->assertForbidden();
});

it('mengarahkan tamu yang membuka lampiran ke login', function () {
    auth()->logout();
    $lampiran = AspirasiLampiran::create(['aspirasi_id' => $this->milikA->id, 'file_path' => 'x', 'mime' => 'application/pdf', 'size' => 1]);

    $this->get(route('admin.lampiran', $lampiran))->assertRedirect(route('filament.admin.auth.login'));
});

it('mengizinkan Pimpinan melihat semua aspirasi', function () {
    $pimpinan = User::factory()->create();
    $pimpinan->assignRole(Role::Pimpinan->value);

    $this->actingAs($pimpinan)->get(AspirasiResource::getUrl('index'))
        ->assertSee('Aspirasi untuk Komisi A')->assertSee('Aspirasi untuk Komisi B');
});

it('mencatat perubahan status di riwayat publik dan audit log beserta pelakunya', function () {
    $this->actingAs($this->adminA);

    Livewire::test(ViewAspirasi::class, ['record' => $this->milikA->getRouteKey()])
        ->callAction('ubahStatus', ['status' => StatusAspirasi::Dikaji->value, 'keterangan_publik' => 'Sedang kami pelajari.'])
        ->assertHasNoActionErrors();

    $a = $this->milikA->fresh();
    expect($a->status)->toBe(StatusAspirasi::Dikaji)
        ->and($a->riwayatStatus()->latest('id')->first()->keterangan_publik)->toBe('Sedang kami pelajari.');

    $log = Activity::query()->where('log_name', 'aspirasi')->where('subject_id', $a->id)->where('event', 'updated')->latest('id')->first();
    expect($log)->not->toBeNull()
        ->and($log->causer_id)->toBe($this->adminA->id)
        ->and(json_encode($log->attribute_changes))->not->toContain('nama_pengirim')->not->toContain('isi');
});

it('memisahkan catatan internal dan balasan publik', function () {
    $this->actingAs($this->adminA);

    Livewire::test(ViewAspirasi::class, ['record' => $this->milikA->getRouteKey()])
        ->callAction('tanggapi', ['tipe' => 'internal', 'isi' => 'Catatan untuk tim'])
        ->callAction('tanggapi', ['tipe' => 'publik', 'isi' => 'Balasan untuk pengirim']);

    expect($this->milikA->tanggapanPublik()->pluck('isi')->all())->toBe(['Balasan untuk pengirim'])
        ->and($this->milikA->tanggapan()->count())->toBe(2);
});

it('mewajibkan ringkasan publik saat aspirasi dipublikasikan', function () {
    $this->actingAs($this->adminA);
    app(UbahStatusAspirasi::class)->handle($this->milikA, StatusAspirasi::Ditindaklanjuti);

    Livewire::test(ViewAspirasi::class, ['record' => $this->milikA->getRouteKey()])
        ->callAction('publikasi', ['is_publik' => true, 'ringkasan_publik' => ''])
        ->assertHasActionErrors(['ringkasan_publik']);

    Livewire::test(ViewAspirasi::class, ['record' => $this->milikA->getRouteKey()])
        ->callAction('publikasi', ['is_publik' => true, 'ringkasan_publik' => 'Ringkasan netral hasil tindak lanjut.'])
        ->assertHasNoActionErrors();

    $this->get('/aspirasi/ditindaklanjuti/'.$this->milikA->public_id)->assertOk()->assertSee('Ringkasan netral hasil tindak lanjut.');
});

it('tidak menyediakan pembuatan atau penghapusan aspirasi oleh admin biasa', function () {
    $pimpinan = User::factory()->create();
    $pimpinan->assignRole(Role::Pimpinan->value);

    expect($pimpinan->can('create', Aspirasi::class))->toBeFalse()
        ->and($pimpinan->can('delete', $this->milikA))->toBeFalse();
});

it('melindungi audit log dari perubahan bahkan oleh Super Admin', function () {
    $super = User::factory()->create();
    $super->assignRole(Role::SuperAdmin->value);
    $this->milikA->update(['status' => StatusAspirasi::Dikaji]);
    $log = Activity::query()->first();

    expect($super->can('viewAny', Activity::class))->toBeTrue()
        ->and($super->can('delete', $log))->toBeFalse()
        ->and($super->can('update', $log))->toBeFalse();
});
