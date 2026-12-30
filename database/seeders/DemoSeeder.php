<?php

namespace Database\Seeders;

use App\Models\Opini;
use Illuminate\Database\Seeder;

/** Data dummy untuk pengujian. Jangan dijalankan bersama data asli. */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminSeeder::class,
            OrganisasiSeeder::class,
            SidangRegulasiSeeder::class,
            AspirasiSeeder::class,
            KontenSeeder::class,
        ]);

        Opini::factory()->count(6)->create();
        Opini::factory()->menunggu()->create();
    }
}
