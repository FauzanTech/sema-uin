<?php

namespace App\Livewire\Komisi;

use App\Enums\JabatanAnggota;
use App\Models\Aspirasi;
use App\Models\Keanggotaan;
use App\Models\Komisi;
use App\Models\Periode;
use App\Models\Regulasi;
use App\Models\Sidang;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.app')]
class Tampil extends Component
{
    public Komisi $komisi;

    public function render()
    {
        $periode = Periode::berjalan();

        $anggota = $periode
            ? Keanggotaan::query()
                ->where('periode_id', $periode->id)
                ->where('komisi_id', $this->komisi->id)
                ->with('anggota.fakultas:id,nama,singkatan')
                ->get()
                ->sortBy(fn (Keanggotaan $k) => [$k->jabatan->bobot(), $k->urutan])
                ->values()
            : collect();

        [$nama, $bidang] = $this->komisi->namaDanBidang();

        return view('livewire.komisi.tampil', [
            'periode' => $periode,
            'anggota' => $anggota,
            'ketua' => $anggota->first(fn ($k) => $k->jabatan === JabatanAnggota::KetuaKomisi),
            'namaKomisi' => $nama,
            'bidang' => $bidang,
            'aspirasi' => Aspirasi::query()->publik()->where('komisi_id', $this->komisi->id)
                ->with(['kategori:id,nama', 'fakultas:id,singkatan', 'komisi:id,singkatan'])
                ->latest('status_changed_at')->limit(3)->get(),
            'regulasi' => Regulasi::query()->publik()->where('komisi_id', $this->komisi->id)
                ->latest('published_at')->limit(5)->get(['id', 'judul', 'slug', 'nomor', 'status', 'jenis']),
            'rapat' => Sidang::query()->terbit()->where('komisi_id', $this->komisi->id)
                ->latest('mulai_at')->limit(4)->get(['id', 'judul', 'slug', 'mulai_at', 'status', 'lokasi']),
            'jumlahAspirasi' => Aspirasi::query()->where('komisi_id', $this->komisi->id)->count(),
            'komisiLain' => Komisi::query()->whereKeyNot($this->komisi->id)->orderBy('urutan')->get(['id', 'nama', 'singkatan', 'slug']),
        ])->layoutData([
            'title' => $this->komisi->nama,
            'description' => $this->komisi->deskripsi,
        ]);
    }
}
