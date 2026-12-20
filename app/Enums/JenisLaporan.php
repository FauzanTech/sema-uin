<?php

namespace App\Enums;

use App\Enums\Concerns\HasBadgeColor;
use App\Enums\Concerns\HasOptions;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum JenisLaporan: string implements HasColor, HasLabel
{
    use HasBadgeColor, HasOptions;

    case PengawasanBem = 'pengawasan_bem';
    case KinerjaSema = 'kinerja_sema';
    case Lpj = 'lpj';

    public function label(): string
    {
        return match ($this) {
            self::PengawasanBem => 'Hasil Pengawasan Eksekutif',
            self::KinerjaSema => 'Laporan Kinerja SEMA',
            self::Lpj => 'LPJ & Akuntabilitas',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::PengawasanBem => 'info',
            self::KinerjaSema => 'ok',
            self::Lpj => 'gold',
        };
    }
}
