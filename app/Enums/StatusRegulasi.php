<?php

namespace App\Enums;

use App\Enums\Concerns\HasBadgeColor;
use App\Enums\Concerns\HasOptions;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum StatusRegulasi: string implements HasColor, HasLabel
{
    use HasBadgeColor, HasOptions;

    case Draf = 'draf';
    case Pembahasan = 'pembahasan';
    case Berlaku = 'berlaku';
    case Diubah = 'diubah';
    case Dicabut = 'dicabut';

    public function label(): string
    {
        return match ($this) {
            self::Draf => 'Draf',
            self::Pembahasan => 'Dalam pembahasan',
            self::Berlaku => 'Berlaku',
            self::Diubah => 'Diubah',
            self::Dicabut => 'Dicabut',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Draf => 'warn',
            self::Pembahasan => 'info',
            self::Berlaku => 'ok',
            self::Diubah => 'mute',
            self::Dicabut => 'bad',
        };
    }

    /** Status yang sudah ditetapkan (dihitung sebagai "regulasi terbit"). */
    public static function ditetapkan(): array
    {
        return [self::Berlaku, self::Diubah, self::Dicabut];
    }
}
