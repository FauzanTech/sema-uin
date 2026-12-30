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
            'pimpinan' => $beranda->pimpinan($periode),
            'komisi' => $beranda->komisi($periode),
            'aspirasi' => $beranda->aspirasiDitindaklanjuti(),
            'berita' => $beranda->beritaTerbaru(),
            'opini' => $beranda->opiniTerbaru(),
            'regulasi' => $beranda->regulasiTerbaru(5),
            'agenda' => $beranda->agendaSidang(),
        ])->layoutData([
            'description' => 'Website resmi Senat Mahasiswa Fakultas Syariah dan Hukum UIN Alauddin Makassar: kirim aspirasi dan opini, baca Law & Track, dan ikuti berita kegiatan mahasiswa.',
        ]);
    }
}
