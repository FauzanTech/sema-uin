<?php

namespace Database\Seeders\Support;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Gambar ilustrasi abstrak (WebP) dengan palet situs, sebagai pengganti foto
 * dokumentasi pada data contoh. Ganti dengan foto asli lewat panel admin.
 */
class ContohGambar
{
    private const PALET = [
        [[15, 81, 50], [201, 162, 39], [228, 239, 232]],
        [[11, 61, 38], [111, 207, 151], [251, 243, 217]],
        [[26, 31, 28], [201, 162, 39], [239, 236, 227]],
        [[18, 41, 28], [229, 195, 90], [228, 239, 232]],
    ];

    public static function buat(string $folder, int $seed, int $w = 1200, int $h = 800): string
    {
        mt_srand($seed);
        [$dasar, $aksen, $terang] = self::PALET[$seed % count(self::PALET)];

        $img = imagecreatetruecolor($w, $h);
        imagefill($img, 0, 0, imagecolorallocate($img, ...$dasar));

        for ($i = 0; $i < 7; $i++) {
            $warna = $i % 3 === 0 ? $aksen : $terang;
            $alpha = mt_rand(70, 110);
            $c = imagecolorallocatealpha($img, $warna[0], $warna[1], $warna[2], $alpha);
            $r = mt_rand((int) ($h * .25), (int) ($h * .9));
            imagefilledellipse($img, mt_rand(-100, $w + 100), mt_rand(-100, $h + 100), $r, $r, $c);
        }

        imagesetthickness($img, 3);
        $garis = imagecolorallocatealpha($img, $aksen[0], $aksen[1], $aksen[2], 40);
        for ($i = 0; $i < 3; $i++) {
            $r = mt_rand(200, 600);
            imageellipse($img, mt_rand(0, $w), mt_rand(0, $h), $r, $r, $garis);
        }

        ob_start();
        imagewebp($img, null, 78);
        $data = ob_get_clean();
        imagedestroy($img);

        $path = trim($folder, '/').'/'.Str::ulid()->toBase32().'.webp';
        Storage::disk('public')->put($path, $data);

        return $path;
    }
}
