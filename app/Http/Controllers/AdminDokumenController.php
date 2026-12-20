<?php

namespace App\Http\Controllers;

use App\Models\AspirasiLampiran;
use App\Models\Pendaftar;
use App\Models\RegulasiVersi;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Berkas privat yang hanya boleh dibuka admin: lampiran aspirasi (dicek
 * lewat AspirasiPolicy, jadi Admin Komisi hanya bisa membuka milik komisinya),
 * CV pendaftar, dan PDF regulasi yang belum dipublikasikan.
 */
class AdminDokumenController extends Controller
{
    public function lampiran(AspirasiLampiran $lampiran): StreamedResponse
    {
        Gate::authorize('view', $lampiran->aspirasi()->withTrashed()->firstOrFail());

        return $this->sajikan($lampiran->file_path, 'lampiran-'.$lampiran->id.($lampiran->isGambar() ? '.webp' : '.pdf'), $lampiran->mime);
    }

    public function cv(Pendaftar $pendaftar): StreamedResponse
    {
        Gate::authorize('view', $pendaftar);
        abort_unless($pendaftar->cv_path, 404);

        return $this->sajikan($pendaftar->cv_path, 'cv-'.$pendaftar->kode.'.pdf', 'application/pdf');
    }

    public function versi(RegulasiVersi $versi): StreamedResponse
    {
        Gate::authorize('view', $versi->regulasi()->withTrashed()->firstOrFail());

        return $this->sajikan($versi->file_path, 'regulasi-v'.$versi->nomor_versi.'.pdf', 'application/pdf');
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
