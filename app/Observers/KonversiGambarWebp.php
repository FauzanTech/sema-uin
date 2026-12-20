<?php

namespace App\Observers;

use App\Services\ImageService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

/**
 * Gambar yang diunggah lewat admin (JPG/PNG) dikonversi ke WebP dan EXIF-nya
 * dibuang sebelum disimpan. File asli dihapus. Kolom diatur per model lewat
 * const KOLOM_GAMBAR = ['cover_path' => 'berita', ...].
 */
class KonversiGambarWebp
{
    public function saving(Model $model): void
    {
        foreach ($model::KOLOM_GAMBAR as $kolom => $folder) {
            $path = $model->{$kolom};

            if (! $path || ! $model->isDirty($kolom) || str_ends_with(strtolower($path), '.webp')) {
                continue;
            }

            $disk = Storage::disk('public');
            if (! $disk->exists($path)) {
                continue;
            }

            try {
                $model->{$kolom} = app(ImageService::class)->simpanSebagaiWebp($disk->path($path), $folder);
                $disk->delete($path);
            } catch (\RuntimeException) {
                // Format tak didukung: biarkan file asli.
            }
        }
    }
}
