<?php

namespace App\Enums;

use App\Enums\Concerns\HasBadgeColor;
use App\Enums\Concerns\HasOptions;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum StatusBerita: string implements HasColor, HasLabel
{
    use HasBadgeColor, HasOptions;

    case Draf = 'draf';
    case Terbit = 'terbit';

    public function label(): string
    {
        return match ($this) {
            self::Draf => 'Draf',
            self::Terbit => 'Terbit',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Draf => 'warn',
            self::Terbit => 'ok',
        };
    }
}
