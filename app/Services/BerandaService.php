<?php

namespace App\Services;

use App\Enums\JabatanAnggota;
use App\Models\Aspirasi;
use App\Models\Berita;
use App\Models\Keanggotaan;
use App\Models\Komisi;
use App\Models\Opini;
use App\Models\Periode;
use App\Models\Regulasi;
use App\Models\Sidang;
use Illuminate\Support\Collection;

/**
 * Kumpulan query untuk halaman beranda. Semua relasi di-eager-load
 * (tanpa N+1) dan dibatasi jumlahnya.
 */
class BerandaService
{
    /** Ketua, Wakil, Sekretaris, Bendahara — urut sesuai jabatan. */
    public function pimpinan(?Periode $periode): Collection
    {
        if (! $periode) {
            return collect();
        }

        return Keanggotaan::query()
            ->where('periode_id', $periode->id)
            ->pimpinan()
            ->with('anggota.fakultas')
            ->get()
            ->sortBy(fn (Keanggotaan $k) => [$k->jabatan->bobot(), $k->urutan])
            ->values();
    }

    /** Komisi beserta ketua komisi & jumlah anggota pada periode tersebut. */
    public function komisi(?Periode $periode): Collection
    {
        if (! $periode) {
            return collect();
        }

        $diPeriode = fn ($q) => $q->where('periode_id', $periode->id);

        return Komisi::query()
            ->orderBy('urutan')
            ->withCount(['keanggotaan as jumlah_anggota' => $diPeriode])
            ->with(['keanggotaan' => fn ($q) => $diPeriode($q)
                ->where('jabatan', JabatanAnggota::KetuaKomisi)
                ->with('anggota.fakultas'),
            ])
            ->get();
    }

    public function aspirasiDitindaklanjuti(int $jumlah = 3): Collection
    {
        return Aspirasi::query()
            ->publik()
            ->with(['kategori:id,nama', 'fakultas:id,singkatan', 'komisi:id,nama,singkatan'])
            ->latest('status_changed_at')
            ->limit($jumlah)
            ->get();
    }

    public function regulasiTerbaru(int $jumlah = 4): Collection
    {
        return Regulasi::query()
            ->publik()
            ->with('komisi:id,nama,singkatan')
            ->latest('published_at')
            ->limit($jumlah)
            ->get();
    }

    public function beritaTerbaru(int $jumlah = 4): Collection
    {
        return Berita::query()->terbit()->latest('published_at')->limit($jumlah)
            ->get(['id', 'judul', 'slug', 'kategori', 'ringkasan', 'isi', 'cover_path', 'cover_alt', 'published_at']);
    }

    public function opiniTerbaru(int $jumlah = 3): Collection
    {
        return Opini::query()->terbit()->latest('published_at')->limit($jumlah)
            ->get(['id', 'judul', 'slug', 'penulis', 'keterangan_penulis', 'kategori', 'ringkasan', 'isi', 'foto_path', 'published_at']);
    }

    public function agendaSidang(int $jumlah = 3): Collection
    {
        return Sidang::query()
            ->terbit()
            ->mendatang()
            ->with('komisi:id,nama,singkatan')
            ->limit($jumlah)
            ->get();
    }
}
