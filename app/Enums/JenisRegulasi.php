<?php

namespace App\Enums;

use App\Enums\Concerns\HasOptions;
use Filament\Support\Contracts\HasLabel;

enum JenisRegulasi: string implements HasLabel
{
    use HasOptions;

    case Peraturan = 'peraturan';
    case Keputusan = 'keputusan';
    case Ketetapan = 'ketetapan';
    case Rekomendasi = 'rekomendasi';
    case UndangUndang = 'undang_undang';
    case SuratEdaran = 'surat_edaran';
    case BeritaAcara = 'berita_acara';
    case Pedoman = 'pedoman';

    public function label(): string
    {
        return match ($this) {
            self::Peraturan => 'Peraturan',
            self::Keputusan => 'Keputusan',
            self::Ketetapan => 'Ketetapan',
            self::Rekomendasi => 'Rekomendasi',
            self::UndangUndang => 'Undang-Undang',
            self::SuratEdaran => 'Surat Edaran',
            self::BeritaAcara => 'Berita Acara',
            self::Pedoman => 'Pedoman & Format',
        };
    }

    /** Kode di nomor dokumen, mis. 03/PER/SEMA/XII/2026. */
    public function kode(): string
    {
        return match ($this) {
            self::Peraturan => 'PER',
            self::Keputusan => 'KEP',
            self::Ketetapan => 'TAP',
            self::Rekomendasi => 'REK',
            self::UndangUndang => 'UU',
            self::SuratEdaran => 'SE',
            self::BeritaAcara => 'BA',
            self::Pedoman => 'PDM',
        };
    }
}
