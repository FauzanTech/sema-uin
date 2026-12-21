<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

use function Laravel\Prompts\password;
use function Laravel\Prompts\text;

/**
 * Membuat atau memperbarui SATU-SATUNYA akun admin.
 * Pemakaian: php artisan sema:admin
 *            php artisan sema:admin --email=admin@kampus.ac.id --nama="Admin SEMA"
 */
class AturAdmin extends Command
{
    protected $signature = 'sema:admin {--email=} {--nama=}';

    protected $description = 'Buat atau perbarui satu-satunya akun admin panel';

    public function handle(): int
    {
        $admin = User::query()->first();

        $nama = $this->option('nama') ?: text('Nama', default: $admin->name ?? 'Admin SEMA', required: true);
        $email = $this->option('email') ?: text('Email', default: $admin->email ?? '', required: true);
        $sandi = password('Kata sandi baru (min. 10 karakter, huruf & angka)', required: true);

        $v = Validator::make(
            ['email' => $email, 'password' => $sandi],
            ['email' => ['required', 'email'], 'password' => ['required', Password::min(10)->letters()->numbers()]],
        );

        if ($v->fails()) {
            foreach ($v->errors()->all() as $pesan) {
                $this->error($pesan);
            }

            return self::FAILURE;
        }

        if ($admin) {
            $admin->update(['name' => $nama, 'email' => $email, 'password' => $sandi, 'is_active' => true]);
            $this->info("Akun admin diperbarui: {$email}");
        } else {
            (new User)->forceFill(['name' => $nama, 'email' => $email, 'password' => $sandi, 'email_verified_at' => now()])->save();
            $this->info("Akun admin dibuat: {$email}");
        }

        return self::SUCCESS;
    }
}
