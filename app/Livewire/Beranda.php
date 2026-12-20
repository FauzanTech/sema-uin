<?php

namespace App\Livewire;

use App\Models\Keanggotaan;
use App\Models\Periode;
use App\Services\BerandaService;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.app')]
class Beranda extends Component
{
    public function render(BerandaService $beranda)
    {
        $periode = Periode::berjalan();

        $pengurus = $periode
            ? Keanggotaan::query()
                ->where('periode_id', $periode->id)
                ->with('anggota:id,nama,slug,fakultas_id,foto_path')
                ->get()
                ->sortBy(fn (Keanggotaan $k) => [$k->jabatan->bobot(), $k->komisi_id, $k->urutan])
                ->values()
            : collect();

        return view('livewire.beranda', [
            'periode' => $periode,
            'pengurus' => $pengurus,
            'jumlahFakultas' => $pengurus->pluck('anggota.fakultas_id')->filter()->unique()->count(),
            'pimpinan' => $beranda->pimpinan($periode),
            'komisi' => $beranda->komisi($periode),
            'aspirasi' => $beranda->aspirasiDitindaklanjuti(),
            'regulasi' => $beranda->regulasiTerbaru(),
            'agenda' => $beranda->agendaSidang(),
        ])->layoutData([
            'description' => 'Senat Mahasiswa UIN: kenali pengurus, baca produk hukum, pantau agenda sidang, dan sampaikan aspirasimu secara anonim.',
        ]);
    }
}
