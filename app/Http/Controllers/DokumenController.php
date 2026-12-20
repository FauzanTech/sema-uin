<?php

namespace App\Http\Controllers;

use App\Models\LaporanKinerja;
use App\Models\Regulasi;
use App\Models\RegulasiVersi;
use App\Models\Sidang;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Menyajikan PDF dari disk privat "dokumen". Hanya dokumen yang sudah
 * dipublikasikan yang bisa diakses; selain itu 404.
 */
class DokumenController extends Controller
{
    public function pratinjau(Regulasi $regulasi, ?int $versi = null): StreamedResponse
    {
        return $this->sajikan($this->versi($regulasi, $versi), $this->namaFile($regulasi), 'inline');
    }

    public function unduh(Regulasi $regulasi, ?int $versi = null): StreamedResponse
    {
        $v = $this->versi($regulasi, $versi);
        Regulasi::query()->whereKey($regulasi->id)->increment('jumlah_unduh');

        return $this->sajikan($v, $this->namaFile($regulasi, $v), 'attachment');
    }

    public function laporan(LaporanKinerja $laporan): StreamedResponse
    {
        abort_unless($laporan->published_at?->lte(now()) && $laporan->file_path, 404);
        LaporanKinerja::query()->whereKey($laporan->id)->increment('jumlah_unduh');

        return $this->stream($laporan->file_path, Str::slug($laporan->judul).'.pdf', 'attachment');
    }

    public function notulensi(Sidang $sidang): StreamedResponse
    {
        $notulensi = $sidang->notulensi()->terbit()->first();
        abort_unless($sidang->published_at?->lte(now()) && $notulensi?->file_path, 404);

        return $this->stream($notulensi->file_path, 'notulensi-'.$sidang->slug.'.pdf', 'inline');
    }

    private function versi(Regulasi $regulasi, ?int $nomor): RegulasiVersi
    {
        abort_unless(Regulasi::query()->publik()->whereKey($regulasi->id)->exists(), 404);

        return RegulasiVersi::query()
            ->where('regulasi_id', $regulasi->id)
            ->when($nomor, fn ($q) => $q->where('nomor_versi', $nomor), fn ($q) => $q->where('is_terkini', true))
            ->firstOr(fn () => abort(404));
    }

    private function namaFile(Regulasi $regulasi, ?RegulasiVersi $v = null): string
    {
        $dasar = Str::slug(($regulasi->nomor ? str_replace('/', '-', $regulasi->nomor).' ' : '').Str::limit($regulasi->judul, 80, ''));

        return $dasar.($v && ! $v->is_terkini ? '-v'.$v->nomor_versi : '').'.pdf';
    }

    private function sajikan(RegulasiVersi $versi, string $nama, string $disposisi): StreamedResponse
    {
        return $this->stream($versi->file_path, $nama, $disposisi);
    }

    private function stream(string $path, string $nama, string $disposisi): StreamedResponse
    {
        $disk = Storage::disk('dokumen');
        abort_unless($disk->exists($path), 404);

        return $disk->response($path, $nama, [
            'Content-Type' => 'application/pdf',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'public, max-age=3600',
        ], $disposisi);
    }
}
