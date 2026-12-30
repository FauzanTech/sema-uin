<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Regulasi;
use Illuminate\Http\RedirectResponse;

/**
 * Tautan dari situs WordPress lama (sudah tersebar di Google, Instagram, dan
 * WhatsApp) diarahkan permanen ke halaman barunya. /opini/{slug} tidak perlu
 * redirect karena alamatnya sama.
 */
class TautanLamaController extends Controller
{
    public const HALAMAN = [
        'home' => '/', 'organisasi' => '/tentang', 'pengurus' => '/struktur',
        'law-tracking' => '/regulasi', 'law-track' => '/regulasi',
        'kirim-aspirasi' => '/aspirasi', 'bank-aspirasi' => '/aspirasi/ditindaklanjuti',
        'kirim-opini' => '/opini/kirim', 'rubrik-opini' => '/opini',
    ];

    public function dokumen(string $slug): RedirectResponse
    {
        abort_unless(Regulasi::query()->publik()->where('slug', $slug)->exists(), 404);

        return redirect()->route('regulasi.tampil', $slug, 301);
    }

    /** Berita WordPress berada langsung di akar: /{slug}. */
    public function berita(string $slug): RedirectResponse
    {
        abort_unless(Berita::query()->terbit()->where('slug', $slug)->exists(), 404);

        return redirect()->route('berita.tampil', $slug, 301);
    }
}
