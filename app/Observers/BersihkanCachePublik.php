<?php

namespace App\Observers;

use App\Models\Periode;
use App\Services\StatistikService;
use Illuminate\Support\Facades\Cache;

/**
 * Konten publik di-cache (statistik, hitungan arsip, sitemap). Setiap kali
 * data sumbernya berubah dari admin, cache terkait dibuang supaya situs
 * langsung menampilkan data terbaru.
 */
class BersihkanCachePublik
{
    public function saved($model): void
    {
        $this->bersihkan();
    }

    public function deleted($model): void
    {
        $this->bersihkan();
    }

    private function bersihkan(): void
    {
        foreach (['sitemap.xml', 'regulasi.tahun', 'regulasi.hitung-status', 'regulasi.hitung-jenis', 'aspirasi.publik.ringkasan', 'beranda.kategori-berita'] as $kunci) {
            Cache::forget($kunci);
        }

        if ($periode = Periode::query()->where('is_aktif', true)->first()) {
            app(StatistikService::class)->lupakan($periode);
        }
    }
}
