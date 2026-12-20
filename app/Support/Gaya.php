<?php

namespace App\Support;

use Illuminate\Support\HtmlString;

/**
 * Tipografi "campur" ala poster gerakan: beberapa huruf awal dalam serif
 * miring di tengah judul grotesk tebal ("Kalender Kegiatan" → *K*alender *K*egiatan).
 *
 * - Tanda bintang memberi kendali manual: "Arsip *regulasi*" → kata "regulasi" miring.
 * - Tanpa tanda bintang: huruf pertama kata pertama dan huruf pertama kata
 *   terakhir (bila ≥ 4 huruf) dibuat miring.
 * Seluruh teks di-escape; hanya <em> yang ditambahkan.
 */
class Gaya
{
    public static function judul(?string $teks): HtmlString
    {
        $teks = trim((string) $teks);

        if ($teks === '') {
            return new HtmlString('');
        }

        if (str_contains($teks, '*')) {
            $html = preg_replace('/\*(.+?)\*/u', '<em>$1</em>', e($teks));

            return new HtmlString($html);
        }

        $kata = preg_split('/(\s+)/u', $teks, -1, PREG_SPLIT_DELIM_CAPTURE);
        $indeksKata = array_values(array_filter(array_keys($kata), fn ($i) => trim($kata[$i]) !== ''));

        $target = [$indeksKata[0]];
        $terakhir = end($indeksKata);
        if (count($indeksKata) > 1 && mb_strlen(preg_replace('/\W/u', '', $kata[$terakhir])) >= 4) {
            $target[] = $terakhir;
        }

        $html = '';
        foreach ($kata as $i => $bagian) {
            if (in_array($i, $target, true) && preg_match('/^(\P{L}*)(\p{L})(.*)$/us', $bagian, $m)) {
                $html .= e($m[1]).'<em>'.e($m[2]).'</em>'.e($m[3]);
            } else {
                $html .= e($bagian);
            }
        }

        return new HtmlString($html);
    }
}
