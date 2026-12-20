<?php

namespace App\Livewire\Struktur;

use App\Enums\JabatanAnggota;
use App\Models\Keanggotaan;
use App\Models\Komisi;
use App\Models\Periode;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('components.layouts.app')]
class Index extends Component
{
    #[Url(as: 'periode', except: '')]
    public string $periode = '';

    #[Computed]
    public function daftarPeriode()
    {
        return Periode::query()->orderByDesc('mulai')->get(['id', 'nama', 'slug', 'is_aktif', 'tema']);
    }

    #[Computed]
    public function periodeTerpilih(): ?Periode
    {
        return $this->daftarPeriode->firstWhere('slug', $this->periode)
            ?? $this->daftarPeriode->firstWhere('is_aktif', true)
            ?? $this->daftarPeriode->first();
    }

    public function render()
    {
        $periode = $this->periodeTerpilih;

        $semua = $periode
            ? Keanggotaan::query()
                ->where('periode_id', $periode->id)
                ->with('anggota.fakultas:id,nama,singkatan')
                ->get()
                ->sortBy(fn (Keanggotaan $k) => [$k->jabatan->bobot(), $k->urutan])
                ->values()
            : collect();

        $pimpinan = $semua->filter(fn ($k) => in_array($k->jabatan, JabatanAnggota::pimpinan(), true))->values();
        $perKomisi = $semua->whereNotNull('komisi_id')->groupBy('komisi_id');

        return view('livewire.struktur.index', [
            'periodeAktif' => $periode,
            'pimpinan' => $pimpinan,
            'komisi' => Komisi::query()->orderBy('urutan')->get(['id', 'nama', 'singkatan', 'slug', 'deskripsi']),
            'perKomisi' => $perKomisi,
            'jumlahAnggota' => $semua->count(),
            'jumlahFakultas' => $semua->pluck('anggota.fakultas_id')->filter()->unique()->count(),
        ])->layoutData([
            'title' => 'Struktur & Anggota',
            'description' => 'Susunan pimpinan, komisi, dan anggota Senat Mahasiswa per periode kepengurusan.',
        ]);
    }
}
