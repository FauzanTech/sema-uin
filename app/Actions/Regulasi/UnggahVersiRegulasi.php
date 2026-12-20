<?php

namespace App\Actions\Regulasi;

use App\Models\Regulasi;
use App\Models\RegulasiVersi;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

/**
 * Mencatat PDF yang sudah tersimpan di disk "dokumen" sebagai versi baru
 * regulasi: menghitung ukuran, SHA-256 (bukti integritas dokumen), jumlah
 * halaman, lalu menjadikannya satu-satunya versi terkini.
 */
class UnggahVersiRegulasi
{
    public function handle(Regulasi $regulasi, string $path, ?string $catatan = null, ?User $oleh = null): RegulasiVersi
    {
        $disk = Storage::disk('dokumen');

        if (! $disk->exists($path)) {
            throw new RuntimeException('File PDF tidak ditemukan.');
        }

        $isi = $disk->get($path);

        if (! str_starts_with($isi, '%PDF-')) {
            $disk->delete($path);
            throw new RuntimeException('File bukan PDF yang valid.');
        }

        return DB::transaction(function () use ($regulasi, $path, $catatan, $oleh, $isi) {
            $nomor = (int) $regulasi->versi()->max('nomor_versi') + 1;

            RegulasiVersi::query()->where('regulasi_id', $regulasi->id)->update(['is_terkini' => false]);

            return RegulasiVersi::create([
                'regulasi_id' => $regulasi->id,
                'nomor_versi' => $nomor,
                'file_path' => $path,
                'file_size' => strlen($isi),
                'file_sha256' => hash('sha256', $isi),
                'jumlah_halaman' => self::hitungHalaman($isi),
                'catatan_perubahan' => $catatan ?: ($nomor === 1 ? 'Naskah awal yang ditetapkan.' : null),
                'is_terkini' => true,
                'uploaded_by' => $oleh?->id,
            ]);
        });
    }

    /** Perkiraan jumlah halaman tanpa library tambahan. */
    public static function hitungHalaman(string $pdf): ?int
    {
        $n = preg_match_all('/\/Type\s*\/Page(?!s)\b/', $pdf);

        return $n > 0 ? $n : null;
    }
}
