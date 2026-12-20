<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Konversi gambar ke WebP memakai GD.
 *
 * Re-encode lewat GD otomatis membuang seluruh metadata EXIF (lokasi GPS,
 * model HP, dll.) — penting untuk lampiran aspirasi anonim. Orientasi
 * dari EXIF diterapkan dulu supaya foto HP tidak tampil miring.
 */
class ImageService
{
    /**
     * @return string path relatif di disk tujuan, mis. "periode/01JF...webp"
     */
    public function simpanSebagaiWebp(
        string $sumber,
        string $folder,
        string $disk = 'public',
        int $lebarMaks = 1920,
        int $kualitas = 82,
    ): string {
        $gambar = $this->muat($sumber);
        $gambar = $this->terapkanOrientasi($gambar, $sumber);
        $gambar = $this->perkecil($gambar, $lebarMaks);

        ob_start();
        imagewebp($gambar, null, $kualitas);
        $isi = ob_get_clean();
        imagedestroy($gambar);

        $path = trim($folder, '/').'/'.Str::ulid()->toBase32().'.webp';
        Storage::disk($disk)->put($path, $isi);

        return $path;
    }

    private function muat(string $sumber): \GdImage
    {
        $info = @getimagesize($sumber);

        $gambar = match ($info['mime'] ?? null) {
            'image/jpeg' => @imagecreatefromjpeg($sumber),
            'image/png' => @imagecreatefrompng($sumber),
            'image/webp' => @imagecreatefromwebp($sumber),
            default => throw new RuntimeException('Format gambar tidak didukung. Gunakan JPG, PNG, atau WebP.'),
        };

        if (! $gambar) {
            throw new RuntimeException('Gambar tidak dapat dibaca.');
        }

        imagepalettetotruecolor($gambar);
        imagealphablending($gambar, true);
        imagesavealpha($gambar, true);

        return $gambar;
    }

    private function terapkanOrientasi(\GdImage $gambar, string $sumber): \GdImage
    {
        if (! function_exists('exif_read_data')) {
            return $gambar;
        }

        $exif = @exif_read_data($sumber);
        $sudut = match ((int) ($exif['Orientation'] ?? 1)) {
            3 => 180,
            6 => -90,
            8 => 90,
            default => 0,
        };

        return $sudut === 0 ? $gambar : imagerotate($gambar, $sudut, 0);
    }

    private function perkecil(\GdImage $gambar, int $lebarMaks): \GdImage
    {
        $lebar = imagesx($gambar);

        if ($lebar <= $lebarMaks) {
            return $gambar;
        }

        $hasil = imagescale($gambar, $lebarMaks, -1, IMG_BICUBIC);
        imagedestroy($gambar);

        return $hasil;
    }
}
