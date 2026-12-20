<?php

namespace App\Enums;

use App\Enums\Concerns\HasBadgeColor;
use App\Enums\Concerns\HasOptions;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum StatusSidang: string implements HasColor, HasLabel
{
    use HasBadgeColor, HasOptions;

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
