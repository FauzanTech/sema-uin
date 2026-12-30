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
    case WakilSekretaris = 'wakil_sekretaris';
    case Bendahara = 'bendahara';
    case WakilBendahara = 'wakil_bendahara';
    case KetuaKomisi = 'ketua_komisi';
    case SekretarisKomisi = 'sekretaris_komisi';
    case Anggota = 'anggota';

    public function label(): string
    {
        return match ($this) {
            self::Ketua => 'Ketua Umum',
            self::WakilKetua => 'Wakil Ketua Umum',
            self::Sekretaris => 'Sekretaris Umum',
            self::WakilSekretaris => 'Wakil Sekretaris Umum',
            self::Bendahara => 'Bendahara Umum',
            self::WakilBendahara => 'Wakil Bendahara',
            self::KetuaKomisi => 'Ketua Komisi',
            self::SekretarisKomisi => 'Sekretaris Komisi',
            self::Anggota => 'Anggota',
        };
    }

    /** @return list<self> Jabatan pimpinan inti (tidak terikat komisi). */
    public static function pimpinan(): array
    {
        return [self::Ketua, self::WakilKetua, self::Sekretaris, self::WakilSekretaris, self::Bendahara, self::WakilBendahara];
    }

    /** Urutan tampil: makin kecil makin atas. */
    public function bobot(): int
    {
        return match ($this) {
            self::Ketua => 1,
            self::WakilKetua => 2,
            self::Sekretaris => 3,
            self::WakilSekretaris => 4,
            self::Bendahara => 5,
            self::WakilBendahara => 6,
            self::KetuaKomisi => 7,
            self::SekretarisKomisi => 8,
            self::Anggota => 9,
        };
    }
}
