<?php

use App\Enums\Role;
use App\Filament\Resources;
use App\Models\Aspirasi;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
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
    'galeri' => [Resources\Galeri\GaleriResource::class, true],
    'halaman' => [Resources\Halaman\HalamanResource::class, true],
    'anggota' => [Resources\Anggota\AnggotaResource::class, true],
    'komisi' => [Resources\Komisi\KomisiResource::class, false],
    'periode' => [Resources\Periode\PeriodeResource::class, false],
    'fakultas' => [Resources\Fakultas\FakultasResource::class, false],
    'rekrutmen' => [Resources\Rekrutmen\RekrutmenResource::class, true],
    'pengguna' => [Resources\User\UserResource::class, true],
    'audit log' => [Resources\AuditLog\AuditLogResource::class, false],
]);

it('merender halaman daftar setiap resource untuk Super Admin', function (string $resource) {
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

it('membatasi menu sesuai role', function (Role $role, array $boleh, array $tidak) {
    $user = User::query()->whereHas('roles', fn ($q) => $q->where('name', $role->value))->firstOrFail();

    foreach ($boleh as $resource) {
        $this->actingAs($user)->get($resource::getUrl('index'))->assertOk();
    }
    foreach ($tidak as $resource) {
        $this->actingAs($user)->get($resource::getUrl('index'))->assertForbidden();
    }
})->with([
    'humas' => [Role::Humas, [Resources\Berita\BeritaResource::class, Resources\Galeri\GaleriResource::class], [Resources\Aspirasi\AspirasiResource::class, Resources\Regulasi\RegulasiResource::class, Resources\User\UserResource::class]],
    'sekretaris' => [Role::Sekretaris, [Resources\Regulasi\RegulasiResource::class, Resources\Sidang\SidangResource::class], [Resources\Aspirasi\AspirasiResource::class, Resources\Berita\BeritaResource::class, Resources\AuditLog\AuditLogResource::class]],
    'admin komisi' => [Role::AdminKomisi, [Resources\Aspirasi\AspirasiResource::class], [Resources\User\UserResource::class, Resources\Berita\BeritaResource::class]],
    'pimpinan' => [Role::Pimpinan, [Resources\Aspirasi\AspirasiResource::class, Resources\AuditLog\AuditLogResource::class], [Resources\User\UserResource::class]],
]);
