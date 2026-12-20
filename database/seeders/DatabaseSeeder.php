<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(RoleSeeder::class);

        // Akun Super Admin awal untuk lokal. Kredensial dari .env (ADMIN_EMAIL/ADMIN_PASSWORD).
        // Di produksi, buat akun lewat tinker dan ganti password segera.
        if (app()->isLocal() || app()->runningUnitTests()) {
            $admin = User::firstOrCreate(
                ['email' => env('ADMIN_EMAIL', 'admin@sema.test')],
                [
                    'name' => 'Super Admin',
                    'password' => env('ADMIN_PASSWORD', 'password'),
                    'email_verified_at' => now(),
                ],
            );

            $admin->syncRoles([Role::SuperAdmin->value]);
        }

        $this->call([
            OrganisasiSeeder::class,
            SidangRegulasiSeeder::class,
            AspirasiSeeder::class,
            KontenSeeder::class,
            ProfilPanggungSeeder::class,
            AkunDemoSeeder::class,
        ]);
    }
}
