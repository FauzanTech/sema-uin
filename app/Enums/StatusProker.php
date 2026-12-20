<?php

namespace App\Enums;

use App\Enums\Concerns\HasBadgeColor;
use App\Enums\Concerns\HasOptions;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum StatusProker: string implements HasColor, HasLabel
{
    use HasBadgeColor, HasOptions;

    case Berjalan = 'berjalan';
    case Sesuai = 'sesuai';
    case Terlambat = 'terlambat';
    case TidakTerlaksana = 'tidak_terlaksana';

    public function label(): string
    {
        return match ($this) {
            self::Berjalan => 'Sedang berjalan',
            self::Sesuai => 'Terlaksana sesuai rencana',
            self::Terlambat => 'Terlambat',
            self::TidakTerlaksana => 'Tidak terlaksana',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Berjalan => 'info',
            self::Sesuai => 'ok',
            self::Terlambat => 'warn',
            self::TidakTerlaksana => 'bad',
        };
    }
}
