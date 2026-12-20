<?php

namespace App\Services;

use App\Models\Aspirasi;

/**
 * Kode tiket aspirasi: ASP-YY-XXXXXX.
 *
 * 6 karakter Crockford Base32 (tanpa I, L, O, U agar tidak tertukar saat
 * diketik) = 32^6 ≈ 1,07 miliar kombinasi. Dipadukan dengan rate limit di
 * halaman lacak, menebak kode orang lain tidak praktis.
 */
class KodeTiketGenerator
{
    private const ALFABET = '0123456789ABCDEFGHJKMNPQRSTVWXYZ';

    private const PANJANG = 6;

    public function buat(): string
    {
        do {
            $kode = $this->acak();
        } while (Aspirasi::withTrashed()->where('kode_tiket', $kode)->exists());

        return $kode;
    }

    public function acak(): string
    {
        $acak = '';

        for ($i = 0; $i < self::PANJANG; $i++) {
            $acak .= self::ALFABET[random_int(0, strlen(self::ALFABET) - 1)];
        }

        return 'ASP-'.now()->format('y').'-'.$acak;
    }

    /** Normalisasi input pengguna: huruf besar, O→0, I/L→1, spasi dibuang. */
    public static function normalisasi(string $input): string
    {
        $kode = strtoupper(preg_replace('/\s+/', '', $input));

        return preg_replace_callback('/^(ASP-\d{2}-)(.+)$/', fn ($m) => $m[1].strtr($m[2], ['O' => '0', 'I' => '1', 'L' => '1']), $kode);
    }
}
