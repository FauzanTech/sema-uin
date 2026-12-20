<?php

namespace Database\Seeders\Support;

/**
 * Membuat PDF sederhana yang valid (teks Helvetica, A4) untuk data contoh,
 * tanpa library tambahan. Hanya dipakai seeder.
 */
class ContohPdf
{
    /** @param  list<string>  $baris */
    public static function buat(string $judul, array $baris, string $kop = 'SENAT MAHASISWA UIN'): string
    {
        $esc = fn (string $t) => str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], iconv('UTF-8', 'Windows-1252//TRANSLIT', $t) ?: $t);

        $isi = "BT /F2 11 Tf 72 790 Td ({$esc($kop)}) Tj ET\n";
        $isi .= "0.06 0.32 0.2 RG 2 w 72 780 m 523 780 l S\n";
        $y = 750;
        foreach (self::bungkus($judul, 60) as $j) {
            $isi .= "BT /F2 14 Tf 72 {$y} Td ({$esc($j)}) Tj ET\n";
            $y -= 20;
        }
        $y -= 10;
        foreach ($baris as $b) {
            foreach (self::bungkus($b, 88) as $p) {
                if ($y < 72) {
                    break 2;
                }
                $isi .= "BT /F1 10.5 Tf 72 {$y} Td ({$esc($p)}) Tj ET\n";
                $y -= 15;
            }
            $y -= 6;
        }

        $obj = [
            '<< /Type /Catalog /Pages 2 0 R >>',
            '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
            '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 4 0 R /F2 5 0 R >> >> /Contents 6 0 R >>',
            '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>',
            '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold /Encoding /WinAnsiEncoding >>',
            '<< /Length '.strlen($isi)." >>\nstream\n{$isi}endstream",
        ];

        $pdf = "%PDF-1.4\n";
        $offset = [];
        foreach ($obj as $i => $o) {
            $offset[] = strlen($pdf);
            $pdf .= ($i + 1)." 0 obj\n{$o}\nendobj\n";
        }
        $xref = strlen($pdf);
        $pdf .= "xref\n0 ".(count($obj) + 1)."\n0000000000 65535 f \n";
        foreach ($offset as $o) {
            $pdf .= sprintf("%010d 00000 n \n", $o);
        }

        return $pdf."trailer\n<< /Size ".(count($obj) + 1)." /Root 1 0 R >>\nstartxref\n{$xref}\n%%EOF\n";
    }

    private static function bungkus(string $teks, int $lebar): array
    {
        return explode("\n", wordwrap($teks, $lebar, "\n", true));
    }
}
