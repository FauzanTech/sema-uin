<?php

use App\Models\Berita;
use App\Models\Periode;
use App\Models\User;
use App\Policies\ActivityPolicy;
use Illuminate\Support\Facades\Gate;
use Spatie\Activitylog\Models\Activity;

it('mengarahkan tamu ke halaman login admin', function () {
    $this->get('/admin')->assertRedirect('/admin/login');
});

it('menampilkan halaman login admin', function () {
    $this->get('/admin/login')->assertOk();
});

it('mengizinkan admin masuk panel dengan akses penuh', function () {
    $this->actingAs(User::factory()->create())->get('/admin')->assertOk();
});

it('menolak akun admin yang dinonaktifkan', function () {
    $this->actingAs(User::factory()->create(['is_active' => false]))->get('/admin')->assertForbidden();
});

it('hanya mengizinkan satu akun admin', function () {
    User::factory()->create();

    expect(fn () => User::factory()->create())->toThrow(LogicException::class);
    expect(User::query()->count())->toBe(1);
});

it('membuat lalu memperbarui satu-satunya admin lewat perintah artisan', function () {
    $this->artisan('sema:admin', ['--email' => 'admin@kampus.ac.id', '--nama' => 'Admin SEMA'])
        ->expectsQuestion('Kata sandi baru (min. 10 karakter, huruf & angka)', 'rahasia12345')
        ->assertSuccessful();

    $this->artisan('sema:admin', ['--email' => 'baru@kampus.ac.id', '--nama' => 'Admin Baru'])
        ->expectsQuestion('Kata sandi baru (min. 10 karakter, huruf & angka)', 'rahasiabaru99')
        ->assertSuccessful();

    expect(User::query()->count())->toBe(1)
        ->and(User::query()->value('email'))->toBe('baru@kampus.ac.id');
});

it('menolak kata sandi lemah', function () {
    $this->artisan('sema:admin', ['--email' => 'admin@kampus.ac.id', '--nama' => 'Admin'])
        ->expectsQuestion('Kata sandi baru (min. 10 karakter, huruf & angka)', 'pendek')
        ->assertFailed();

    expect(User::query()->count())->toBe(0);
});

it('menyediakan halaman profil untuk mengganti kata sandi', function () {
    $this->actingAs(User::factory()->create())->get('/admin/profile')->assertOk();
});

it('mengabaikan file policy lama yang mungkin tertinggal', function () {
    expect(Gate::getPolicyFor(Berita::class))->toBeNull()
        ->and(Gate::getPolicyFor(Activity::class))->toBeInstanceOf(ActivityPolicy::class);
});

it('hanya menyisakan satu periode aktif saat periode baru dibuat langsung aktif', function () {
    $lama = Periode::factory()->create(['is_aktif' => true]);
    $baru = Periode::factory()->create(['is_aktif' => true]);

    expect(Periode::query()->where('is_aktif', true)->pluck('id')->all())->toBe([$baru->id])
        ->and($lama->fresh()->is_aktif)->toBeFalse();
});
