<?php

use App\Filament\Resources;
use App\Models\Aspirasi;
use App\Models\User;
use Database\Seeders\DemoSeeder;

beforeEach(function () {
    $this->seed(DemoSeeder::class);
    $this->admin = User::query()->where('email', env('ADMIN_EMAIL', 'admin@sema.test'))->firstOrFail();
});

dataset('daftar_resource', [
    'aspirasi' => [Resources\Aspirasi\AspirasiResource::class, false],
    'kategori aspirasi' => [Resources\KategoriAspirasi\KategoriAspirasiResource::class, false],
    'pesan kontak' => [Resources\PesanKontak\PesanKontakResource::class, false],
    'regulasi' => [Resources\Regulasi\RegulasiResource::class, true],
    'sidang' => [Resources\Sidang\SidangResource::class, true],
    'pengawasan' => [Resources\PengawasanProker\PengawasanProkerResource::class, false],
    'laporan' => [Resources\LaporanKinerja\LaporanKinerjaResource::class, false],
    'berita' => [Resources\Berita\BeritaResource::class, true],
    'opini' => [Resources\Opini\OpiniResource::class, true],
    'galeri' => [Resources\Galeri\GaleriResource::class, true],
    'halaman' => [Resources\Halaman\HalamanResource::class, true],
    'anggota' => [Resources\Anggota\AnggotaResource::class, true],
    'komisi' => [Resources\Komisi\KomisiResource::class, false],
    'periode' => [Resources\Periode\PeriodeResource::class, false],
    'fakultas' => [Resources\Fakultas\FakultasResource::class, false],
    'rekrutmen' => [Resources\Rekrutmen\RekrutmenResource::class, true],
    'audit log' => [Resources\AuditLog\AuditLogResource::class, false],
]);

it('merender halaman daftar setiap resource untuk admin', function (string $resource) {
    $this->actingAs($this->admin)->get($resource::getUrl('index'))->assertOk();
})->with('daftar_resource');

it('merender halaman buat & edit resource', function (string $resource, bool $punyaHalaman) {
    if (! $punyaHalaman) {
        expect(true)->toBeTrue();

        return;
    }

    $record = $resource::getModel()::query()->first();

    $this->actingAs($this->admin)->get($resource::getUrl('create'))->assertOk();
    $this->actingAs($this->admin)->get($resource::getUrl('edit', ['record' => $record]))->assertOk();
})->with('daftar_resource');

it('merender dasbor dan halaman detail aspirasi', function () {
    $aspirasi = Aspirasi::query()->first();

    $this->actingAs($this->admin)->get('/admin')->assertOk()->assertSee('Aspirasi baru');
    $this->actingAs($this->admin)
        ->get(Resources\Aspirasi\AspirasiResource::getUrl('view', ['record' => $aspirasi]))
        ->assertOk()
        ->assertSee($aspirasi->kode_tiket);
});

it('tidak menyediakan menu kelola pengguna karena hanya ada satu admin', function () {
    expect(class_exists('App\\Filament\\Resources\\User\\UserResource'))->toBeFalse();
    $this->actingAs($this->admin)->get('/admin')->assertOk()->assertDontSee('Pengguna Admin');
});
