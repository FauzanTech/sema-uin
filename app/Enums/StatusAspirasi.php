<?php

namespace App\Enums;

use App\Enums\Concerns\HasBadgeColor;
use App\Enums\Concerns\HasOptions;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum StatusAspirasi: string implements HasColor, HasLabel
{
    use HasBadgeColor, HasOptions;

    case Diterima = 'diterima';
    case Dikaji = 'dikaji';
    case Ditindaklanjuti = 'ditindaklanjuti';
    case Selesai = 'selesai';
    case Ditolak = 'ditolak';

    public function label(): string
    {
        return match ($this) {
            self::Diterima => 'Diterima',
            self::Dikaji => 'Dikaji',
            self::Ditindaklanjuti => 'Ditindaklanjuti',
            self::Selesai => 'Selesai',
            self::Ditolak => 'Tidak dapat ditindaklanjuti',
        };
    }

    /** Varian warna untuk <x-badge>. */
    public function color(): string
    {
        return match ($this) {
            self::Diterima => 'mute',
            self::Dikaji => 'info',
            self::Ditindaklanjuti => 'warn',
            self::Selesai => 'ok',
            self::Ditolak => 'bad',
        };
    }

    /** Status yang dihitung sebagai "ditindaklanjuti" di statistik publik. */
    public static function sudahDitindaklanjuti(): array
    {
        return [self::Ditindaklanjuti, self::Selesai];
    }

    /** Urutan tahap di timeline publik (Ditolak tidak termasuk alur normal). */
    public static function alur(): array
    {
        return [self::Diterima, self::Dikaji, self::Ditindaklanjuti, self::Selesai];
    }
}
