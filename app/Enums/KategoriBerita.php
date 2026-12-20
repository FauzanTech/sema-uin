<?php

namespace App\Enums;

use App\Enums\Concerns\HasBadgeColor;
use App\Enums\Concerns\HasOptions;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum KategoriBerita: string implements HasColor, HasLabel
{
    use HasBadgeColor, HasOptions;

    case Kegiatan = 'kegiatan';
    case Sidang = 'sidang';
    case Pengumuman = 'pengumuman';
    case SiaranPers = 'siaran_pers';
    case Opini = 'opini';

    public function label(): string
    {
        return match ($this) {
            self::Kegiatan => 'Kegiatan',
            self::Sidang => 'Sidang',
            self::Pengumuman => 'Pengumuman',
            self::SiaranPers => 'Siaran Pers',
            self::Opini => 'Opini',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Kegiatan => 'ok',
            self::Sidang => 'info',
            self::Pengumuman => 'gold',
            self::SiaranPers => 'warn',
            self::Opini => 'mute',
        };
    }
}
