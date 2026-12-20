<?php

namespace App\Enums;

use App\Enums\Concerns\HasOptions;

enum StatusSidang: string
{
    use HasOptions;

    case Dijadwalkan = 'dijadwalkan';
    case Berlangsung = 'berlangsung';
    case Selesai = 'selesai';
    case Ditunda = 'ditunda';

    public function label(): string
    {
        return match ($this) {
            self::Dijadwalkan => 'Dijadwalkan',
            self::Berlangsung => 'Berlangsung',
            self::Selesai => 'Selesai',
            self::Ditunda => 'Ditunda',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Dijadwalkan => 'info',
            self::Berlangsung => 'warn',
            self::Selesai => 'ok',
            self::Ditunda => 'bad',
        };
    }
}
