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
    case Pengabdian = 'pengabdian';
    case Himpunan = 'himpunan';
    case Kemitraan = 'kemitraan';

    public function label(): string
    {
        return match ($this) {
            self::Kegiatan => 'Kegiatan',
            self::Sidang => 'Sidang',
            self::Pengumuman => 'Pengumuman',
            self::SiaranPers => 'Siaran Pers',
            self::Opini => 'Opini',
            self::Pengabdian => 'KKN & Pengabdian',
            self::Himpunan => 'Himpunan & Ormawa',
            self::Kemitraan => 'Kerja Sama',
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
            self::Pengabdian => 'info',
            self::Himpunan => 'gold',
            self::Kemitraan => 'mute',
        };
    }
}
