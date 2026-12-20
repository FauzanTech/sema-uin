<?php

namespace App\Livewire;

use App\Models\Halaman;
use App\Models\Komisi;
use App\Models\Periode;
use App\Services\StatistikService;
use Livewire\Attributes\Layout;
use Livewire\Component;

/**
 * Halaman Tentang. Konten terstruktur (tugas, fungsi, wewenang, visi-misi,
 * sejarah, filosofi logo & warna) diambil dari tabel `halaman` slug "tentang"
 * sehingga bisa diedit Humas lewat admin.
 */
#[Layout('components.layouts.app')]
class Tentang extends Component
{
    public function render(StatistikService $statistik)
    {
        $periode = Periode::berjalan();

        return view('livewire.tentang', [
            'halaman' => Halaman::ambil('tentang'),
            'periode' => $periode,
            'komisi' => Komisi::query()->orderBy('urutan')->get(['id', 'nama', 'singkatan', 'slug', 'deskripsi']),
            'jumlahAnggota' => $periode ? $periode->keanggotaan()->count() : 0,
            'angka' => $statistik->beranda($periode),
        ])->layoutData([
            'title' => 'Tentang SEMA',
            'description' => 'Tugas, fungsi, dan wewenang Senat Mahasiswa; visi-misi, sejarah, serta filosofi logo dan warna identitas kami.',
        ]);
    }
}
