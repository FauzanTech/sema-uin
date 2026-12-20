<?php

namespace App\Enums;

use App\Enums\Concerns\HasOptions;

enum JenisSidang: string
{
    use HasOptions;

    case Pleno = 'pleno';
    case Umum = 'umum';
    case Istimewa = 'istimewa';
    case RapatKomisi = 'rapat_komisi';
    case Rdp = 'rdp';

    public function label(): string
    {
        return match ($this) {
            self::Pleno => 'Sidang Pleno',
            self::Umum => 'Sidang Umum',
            self::Istimewa => 'Sidang Istimewa',
            self::RapatKomisi => 'Rapat Komisi',
            self::Rdp => 'Rapat Dengar Pendapat',
        };
    }
}
