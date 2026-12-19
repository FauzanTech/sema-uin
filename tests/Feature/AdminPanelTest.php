<?php

use App\Enums\Role;
use App\Models\User;
use Database\Seeders\RoleSeeder;

beforeEach(fn () => $this->seed(RoleSeeder::class));

it('mengarahkan tamu ke halaman login admin', function () {
    $this->get('/admin')->assertRedirect('/admin/login');
});

it('menampilkan halaman login admin', function () {
    $this->get('/admin/login')->assertOk();
});

it('menolak pengguna tanpa role admin', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->get('/admin')->assertForbidden();
});

it('menolak akun admin yang dinonaktifkan', function () {
    $user = User::factory()->create(['is_active' => false]);
    $user->assignRole(Role::SuperAdmin->value);

    $this->actingAs($user)->get('/admin')->assertForbidden();
});

it('mengizinkan setiap role admin masuk panel', function (Role $role) {
    $user = User::factory()->create();
    $user->assignRole($role->value);

    $this->actingAs($user)->get('/admin')->assertOk();
})->with(Role::cases());
