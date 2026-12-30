<?php

namespace App\Http\Controllers;

use App\Models\AspirasiLampiran;
use App\Models\Opini;
use App\Models\Pendaftar;
use App\Models\RegulasiVersi;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Berkas privat yang hanya boleh dibuka admin yang sedang login: lampiran
 * aspirasi, CV pendaftar, dan PDF regulasi (termasuk yang belum dipublikasikan).
 * Route-nya memakai middleware "auth"; akun nonaktif ditolak di sini.
 */
class AdminDokumenController extends Controller
{
    public function lampiran(AspirasiLampiran $lampiran): StreamedResponse
    {
        $this->pastikanAdmin();

        return $this->sajikan($lampiran->file_path, 'lampiran-'.$lampiran->id.($lampiran->isGambar() ? '.webp' : '.pdf'), $lampiran->mime);
    }

    public function cv(Pendaftar $pendaftar): StreamedResponse
    {
        $this->pastikanAdmin();
        abort_unless($pendaftar->cv_path, 404);

        return $this->sajikan($pendaftar->cv_path, 'cv-'.$pendaftar->kode.'.pdf', 'application/pdf');
    }

    public function versi(RegulasiVersi $versi): StreamedResponse
    {
        $this->pastikanAdmin();

        return $this->sajikan($versi->file_path, 'regulasi-v'.$versi->nomor_versi.'.pdf', 'application/pdf');
    }

    /** Naskah Word tidak bisa dipratinjau browser, jadi selalu diunduh. */
    public function naskah(int $opini): StreamedResponse
    {
        $this->pastikanAdmin();
        $opini = Opini::withTrashed()->findOrFail($opini);
        abort_unless($opini->naskah_path && Storage::disk('dokumen')->exists($opini->naskah_path), 404);

        return Storage::disk('dokumen')->download(
            $opini->naskah_path,
            'naskah-'.$opini->slug.'.'.pathinfo($opini->naskah_path, PATHINFO_EXTENSION),
            ['X-Content-Type-Options' => 'nosniff', 'Cache-Control' => 'private, no-store'],
        );
    }

    private function pastikanAdmin(): void
    {
        abort_unless(auth()->user()?->is_active, 403);
    }

    private function sajikan(string $path, string $nama, string $mime): StreamedResponse
    {
        $disk = Storage::disk('dokumen');
        abort_unless($disk->exists($path), 404);

        return $disk->response($path, $nama, [
            'Content-Type' => $mime,
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ], 'inline');
    }
}
