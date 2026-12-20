<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\Komisi;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Satu akun per role untuk mencoba hak akses di lokal. Tidak dijalankan di produksi.
 * Password sama dengan ADMIN_PASSWORD di .env.
 */
class AkunDemoSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->isLocal() && ! app()->runningUnitTests()) {
            return;
        }

        $akun = [
            ['pimpinan@sema.test', 'Pimpinan SEMA', Role::Pimpinan, null],
            ['komisi-a@sema.test', 'Admin Komisi A', Role::AdminKomisi, 'A'],
            ['komisi-b@sema.test', 'Admin Komisi B', Role::AdminKomisi, 'B'],
            ['komisi-c@sema.test', 'Admin Komisi C', Role::AdminKomisi, 'C'],
            ['sekretaris@sema.test', 'Sekretaris SEMA', Role::Sekretaris, null],
            ['humas@sema.test', 'Humas SEMA', Role::Humas, null],
        ];

        foreach ($akun as [$email, $nama, $role, $komisi]) {
            $user = User::firstOrCreate(['email' => $email], [
                'name' => $nama,
                'password' => env('ADMIN_PASSWORD', 'password'),
                'email_verified_at' => now(),
                'komisi_id' => $komisi ? Komisi::query()->where('singkatan', $komisi)->value('id') : null,
            ]);
            $user->syncRoles([$role->value]);
        }
    }
}
