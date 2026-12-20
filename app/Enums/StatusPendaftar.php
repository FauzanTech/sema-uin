<?php

namespace App\Enums;

use App\Enums\Concerns\HasBadgeColor;
use App\Enums\Concerns\HasOptions;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum StatusPendaftar: string implements HasColor, HasLabel
{
    use HasBadgeColor, HasOptions;

    case Baru = 'baru';
    case SeleksiBerkas = 'seleksi_berkas';
    case Wawancara = 'wawancara';
    case Diterima = 'diterima';
    case Ditolak = 'ditolak';

    public function label(): string
    {
        return match ($this) {
            self::Baru => 'Baru masuk',
            self::SeleksiBerkas => 'Seleksi berkas',
            self::Wawancara => 'Wawancara',
            self::Diterima => 'Diterima',
            self::Ditolak => 'Belum lolos',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Baru => 'mute',
            self::SeleksiBerkas => 'info',
            self::Wawancara => 'warn',
            self::Diterima => 'ok',
            self::Ditolak => 'bad',
        };
    }
}
