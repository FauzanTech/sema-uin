<?php

namespace App\Enums;

use App\Enums\Concerns\HasBadgeColor;
use App\Enums\Concerns\HasOptions;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum StatusOpini: string implements HasColor, HasLabel
{
    use HasBadgeColor, HasOptions;

    case Menunggu = 'menunggu';
    case Terbit = 'terbit';
    case Ditolak = 'ditolak';

    public function label(): string
    {
        return match ($this) {
            self::Menunggu => 'Menunggu tinjauan',
            self::Terbit => 'Terbit',
            self::Ditolak => 'Tidak dimuat',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Menunggu => 'warn',
            self::Terbit => 'ok',
            self::Ditolak => 'bad',
        };
    }
}
