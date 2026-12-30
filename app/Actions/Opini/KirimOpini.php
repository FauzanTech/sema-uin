<?php

namespace App\Actions\Opini;

use App\Enums\StatusOpini;
use App\Models\Opini;
use App\Services\ImageService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Menyimpan kiriman opini sebagai "menunggu". Naskah disimpan di disk privat
 * dengan nama acak; foto dikonversi ke WebP sehingga EXIF/GPS-nya terbuang.
 */
class KirimOpini
{
    public function __construct(private ImageService $gambar) {}

    /** @param array{penulis:string, keterangan_penulis?:?string, kontak_penulis?:?string, judul:string, kategori?:?string, isi?:?string} $data */
    public function handle(array $data, ?UploadedFile $naskah = null, ?UploadedFile $foto = null): Opini
    {
        $naskahPath = $naskah?->storeAs(
            'opini',
            Str::ulid()->toBase32().'.'.Str::lower($naskah->getClientOriginalExtension()),
            'dokumen',
        ) ?: null;
        $fotoPath = null;

        try {
            $fotoPath = $foto ? $this->gambar->simpanSebagaiWebp($foto->getRealPath(), 'opini', lebarMaks: 1200) : null;
            $bersih = fn (string $k) => Str::squish(strip_tags((string) ($data[$k] ?? ''))) ?: null;

            return Opini::create([
                'judul' => $bersih('judul'),
                'penulis' => $bersih('penulis'),
                'keterangan_penulis' => $bersih('keterangan_penulis'),
                'kontak_penulis' => $bersih('kontak_penulis'),
                'kategori' => $data['kategori'] ?? null ?: null,
                'isi' => $this->keParagraf((string) ($data['isi'] ?? '')),
                'naskah_path' => $naskahPath,
                'foto_path' => $fotoPath,
                'status' => StatusOpini::Menunggu,
            ]);
        } catch (\Throwable $e) {
            if ($naskahPath) {
                Storage::disk('dokumen')->delete($naskahPath);
            }
            if ($fotoPath) {
                Storage::disk('public')->delete($fotoPath);
            }

            throw $e;
        }
    }

    /** Teks polos dari textarea menjadi paragraf HTML yang sudah di-escape. */
    private function keParagraf(string $teks): ?string
    {
        $paragraf = array_filter(array_map('trim', preg_split('/\R\s*\R/u', trim($teks)) ?: []));

        return $paragraf ? implode('', array_map(fn ($p) => '<p>'.nl2br(e($p), false).'</p>', $paragraf)) : null;
    }
}
