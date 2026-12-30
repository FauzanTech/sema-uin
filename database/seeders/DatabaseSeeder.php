<?php

namespace Database\Seeders;

use App\Actions\Impor\ImporSitusLama;
use Illuminate\Database\Seeder;

/**
 * Data asli SEMA-FSH UINAM dari situs lama. Untuk data dummy yang mengisi semua
 * fitur (sidang, pengawasan, rekrutmen, galeri): --seeder=DemoSeeder.
 */
class DatabaseSeeder extends Seeder
{
    public function run(ImporSitusLama $impor): void
    {
        $this->call(AdminSeeder::class);
        $impor->handle(denganBerkas: ! app()->runningUnitTests());
    }
}
