<?php

use App\Services\ImageService;
use Illuminate\Support\Facades\Storage;

function buatJpegSementara(int $lebar, int $tinggi): string
{
    $path = tempnam(sys_get_temp_dir(), 'sema').'.jpg';
    $gambar = imagecreatetruecolor($lebar, $tinggi);
    imagefill($gambar, 0, 0, imagecolorallocate($gambar, 15, 81, 50));
    imagejpeg($gambar, $path, 90);
    imagedestroy($gambar);

    return $path;
}

it('mengonversi foto ke WebP dengan nama acak dan memperkecil lebar', function () {
    Storage::fake('public');
    $sumber = buatJpegSementara(3000, 1500);

    $path = app(ImageService::class)->simpanSebagaiWebp($sumber, 'periode', lebarMaks: 2400);

    expect($path)->toMatch('#^periode/[0-9A-Z]{26}\.webp$#');
    Storage::disk('public')->assertExists($path);

    $info = getimagesizefromstring(Storage::disk('public')->get($path));
    expect($info['mime'])->toBe('image/webp')
        ->and($info[0])->toBe(2400)
        ->and($info[1])->toBe(1200);

    @unlink($sumber);
});

it('menolak file yang bukan gambar', function () {
    $sumber = tempnam(sys_get_temp_dir(), 'sema');
    file_put_contents($sumber, '%PDF-1.4 bukan gambar');

    expect(fn () => app(ImageService::class)->simpanSebagaiWebp($sumber, 'x'))
        ->toThrow(RuntimeException::class);

    @unlink($sumber);
});
