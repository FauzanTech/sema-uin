<?php

namespace App\Enums;

use App\Enums\Concerns\HasOptions;
use Filament\Support\Contracts\HasLabel;

enum JenisRelasiRegulasi: string implements HasLabel
{
    use HasOptions;

    case Mengubah = 'mengubah';
    case Mencabut = 'mencabut';
    case Merujuk = 'merujuk';

    public function label(): string
    {
        return match ($this) {
            self::Mengubah => 'Mengubah',
            self::Mencabut => 'Mencabut',
            self::Merujuk => 'Merujuk',
        };
    }
}
