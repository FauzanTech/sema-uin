<?php

namespace App\Enums;

use App\Enums\Concerns\HasOptions;
use Filament\Support\Contracts\HasLabel;

enum JabatanAnggota: string implements HasLabel
{
    use HasOptions;

    case Ketua = 'ketua';
    case WakilKetua = 'wakil_ketua';
    case Sekretaris = 'sekretaris';
    case Bendahara = 'bendahara';
    case KetuaKomisi = 'ketua_komisi';
    case SekretarisKomisi = 'sekretaris_komisi';
    case Anggota = 'anggota';

    public function label(): string
    {
        return match ($this) {
            self::Ketua => 'Ketua',
            self::WakilKetua => 'Wakil Ketua',
            self::Sekretaris => 'Sekretaris Umum',
            self::Bendahara => 'Bendahara Umum',
            self::KetuaKomisi => 'Ketua Komisi',
            self::SekretarisKomisi => 'Sekretaris Komisi',
            self::Anggota => 'Anggota',
        };
    }

    /** @return list<self> Jabatan pimpinan inti (tidak terikat komisi). */
    public static function pimpinan(): array
    {
        return [self::Ketua, self::WakilKetua, self::Sekretaris, self::Bendahara];
    }

    /** Urutan tampil: makin kecil makin atas. */
    public function bobot(): int
    {
        return match ($this) {
            self::Ketua => 1,
            self::WakilKetua => 2,
            self::Sekretaris => 3,
            self::Bendahara => 4,
            self::KetuaKomisi => 5,
            self::SekretarisKomisi => 6,
            self::Anggota => 7,
        };
    }
}
