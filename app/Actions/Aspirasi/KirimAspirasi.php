<?php

namespace App\Actions\Aspirasi;

use App\Enums\StatusAspirasi;
use App\Models\Aspirasi;
use App\Models\AspirasiLampiran;
use App\Models\AspirasiRiwayatStatus;
use App\Models\KategoriAspirasi;
use App\Services\ImageService;
use App\Services\KodeTiketGenerator;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Menyimpan aspirasi baru.
 *
 * Anonimitas dijamin di sini (bukan di form): bila is_anonim, nama/email/NIM
 * dibuang walaupun request mengirimkannya. Tidak ada IP, user agent, maupun
 * nama file asli lampiran yang disimpan. Gambar dikonversi ke WebP sehingga
 * metadata EXIF (lokasi GPS, model HP) ikut terbuang.
 */
class KirimAspirasi
{
    public function __construct(
        private KodeTiketGenerator $kode,
        private ImageService $gambar,
    ) {}

    /**
     * @param  array{kategori_id:int, fakultas_id:?int, judul:string, isi:string, is_anonim:bool, nama_pengirim?:?string, email_pengirim?:?string, nim_pengirim?:?string, no_hp_pengirim?:?string, angkatan_pengirim?:?int}  $data
     * @param  list<UploadedFile>  $lampiran
     */
    public function handle(array $data, array $lampiran = []): Aspirasi
    {
        $kategori = KategoriAspirasi::query()->where('is_aktif', true)->findOrFail($data['kategori_id']);
        $anonim = (bool) $data['is_anonim'];

        // Simpan file lebih dulu (di luar transaksi) lalu hapus bila insert gagal.
        $file = array_map(fn (UploadedFile $f) => $this->simpanLampiran($f), $lampiran);

        try {
            return DB::transaction(function () use ($data, $kategori, $anonim, $file) {
                $aspirasi = Aspirasi::create([
                    'kode_tiket' => $this->kode->buat(),
                    'public_id' => (string) Str::ulid(),
                    'kategori_id' => $kategori->id,
                    'fakultas_id' => $data['fakultas_id'] ?? null,
                    'komisi_id' => $kategori->komisi_default_id,
                    'judul' => Str::squish(strip_tags($data['judul'])),
                    'isi' => trim(strip_tags($data['isi'])),
                    'is_anonim' => $anonim,
                    'nama_pengirim' => $anonim ? null : (Str::squish(strip_tags((string) ($data['nama_pengirim'] ?? ''))) ?: null),
                    'email_pengirim' => $anonim ? null : (Str::lower(trim((string) ($data['email_pengirim'] ?? ''))) ?: null),
                    'nim_pengirim' => $anonim ? null : (trim((string) ($data['nim_pengirim'] ?? '')) ?: null),
                    'no_hp_pengirim' => $anonim ? null : (trim((string) ($data['no_hp_pengirim'] ?? '')) ?: null),
                    'angkatan_pengirim' => $anonim ? null : ($data['angkatan_pengirim'] ?? null ?: null),
                    'status' => StatusAspirasi::Diterima,
                    'is_publik' => false,
                    'status_changed_at' => now(),
                ]);

                AspirasiRiwayatStatus::create([
                    'aspirasi_id' => $aspirasi->id,
                    'status_dari' => null,
                    'status_ke' => StatusAspirasi::Diterima,
                    'keterangan_publik' => 'Aspirasi diterima dan diteruskan ke komisi terkait.',
                    'created_at' => now(),
                ]);

                foreach ($file as $f) {
                    AspirasiLampiran::create(['aspirasi_id' => $aspirasi->id] + $f);
                }

                return $aspirasi;
            });
        } catch (\Throwable $e) {
            foreach ($file as $f) {
                Storage::disk('dokumen')->delete($f['file_path']);
            }

            throw $e;
        }
    }

    /** @return array{file_path:string, mime:string, size:int} */
    private function simpanLampiran(UploadedFile $file): array
    {
        $mime = (string) $file->getMimeType();

        if (str_starts_with($mime, 'image/')) {
            $path = $this->gambar->simpanSebagaiWebp($file->getRealPath(), 'aspirasi', 'dokumen', lebarMaks: 1600);

            return ['file_path' => $path, 'mime' => 'image/webp', 'size' => Storage::disk('dokumen')->size($path)];
        }

        $path = $file->storeAs('aspirasi', Str::ulid()->toBase32().'.pdf', 'dokumen');

        return ['file_path' => $path, 'mime' => 'application/pdf', 'size' => (int) $file->getSize()];
    }
}
