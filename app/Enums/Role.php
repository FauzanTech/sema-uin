<?php

namespace App\Enums;

/**
 * Lima role admin (CLAUDE.md). Nilai string = nama role di spatie/laravel-permission.
 * Hak akses rinci per resource diatur lewat Policy di Tahap 6.
 */
enum Role: string
{
    case SuperAdmin = 'super_admin';
    case Pimpinan = 'pimpinan';
    case AdminKomisi = 'admin_komisi';
    case Sekretaris = 'sekretaris';
    case Humas = 'humas';

    public function label(): string
    {
        return match ($this) {
            self::SuperAdmin => 'Super Admin',
            self::Pimpinan => 'Pimpinan',
            self::AdminKomisi => 'Admin Komisi',
            self::Sekretaris => 'Sekretaris',
            self::Humas => 'Humas',
        };
    }

    /** @return list<string> */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
