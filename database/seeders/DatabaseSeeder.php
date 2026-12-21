<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Satu-satunya akun admin, hanya untuk lokal. Kredensial dari .env (ADMIN_EMAIL/ADMIN_PASSWORD).
        // Di produksi, buat lewat: php artisan sema:admin
        if ((app()->isLocal() || app()->runningUnitTests()) && ! User::query()->exists()) {
            User::create([
                'name' => 'Admin SEMA',
                'email' => env('ADMIN_EMAIL', 'admin@sema.test'),
                'password' => env('ADMIN_PASSWORD', 'password'),
                'email_verified_at' => now(),
            ]);
        }

        $this->call([
            OrganisasiSeeder::class,
            SidangRegulasiSeeder::class,
            AspirasiSeeder::class,
            KontenSeeder::class,
            ProfilPanggungSeeder::class,
        ]);
    }
}
