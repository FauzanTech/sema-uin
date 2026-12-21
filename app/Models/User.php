<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'is_active',
    ];

    /**
     * Default model, selaras dengan default kolom di migration.
     */
    protected $attributes = [
        'is_active' => true,
    ];

    /**
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'is_active' => 'boolean',
            'password' => 'hashed',
        ];
    }

    /**
     * Website ini hanya punya SATU akun admin. Membuat akun kedua ditolak;
     * gunakan `php artisan sema:admin` untuk mengganti email/kata sandi admin.
     */
    protected static function booted(): void
    {
        static::creating(function () {
            if (static::query()->exists()) {
                throw new \LogicException('Hanya boleh ada satu akun admin. Ubah akun yang ada dengan: php artisan sema:admin');
            }
        });
    }

    /**
     * Satu akun admin dengan akses penuh. Tidak ada registrasi publik;
     * akun dibuat lewat `php artisan sema:admin`. Akun nonaktif ditolak.
     */
    public function canAccessPanel(Panel $panel): bool
    {
        return $this->is_active;
    }
}
