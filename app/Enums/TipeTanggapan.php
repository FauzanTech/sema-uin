<?php

namespace App\Enums;

use App\Enums\Concerns\HasBadgeColor;
use App\Enums\Concerns\HasOptions;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum TipeTanggapan: string implements HasColor, HasLabel
{
    use HasBadgeColor, HasOptions;

    case Internal = 'internal';
    case Publik = 'publik';

    public function label(): string
    {
        return match ($this) {
            self::Internal => 'Catatan internal',
            self::Publik => 'Balasan publik',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Internal => 'mute',
            self::Publik => 'ok',
        };
    }
}
