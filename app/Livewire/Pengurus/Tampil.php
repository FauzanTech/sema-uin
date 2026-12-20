<?php

namespace App\Livewire\Pengurus;

use App\Models\Anggota;
use App\Models\Keanggotaan;
use App\Models\Periode;
use Livewire\Attributes\Layout;
use Livewire\Component;

/**
 * "Panggung" satu pengurus: perkenalan, isu yang dikawal, fakta unik,
 * jejak jabatan lintas periode, dan rekan satu tim.
 */
#[Layout('components.layouts.app')]
class Tampil extends Component
{
    public Anggota $anggota;

    public function mount(Anggota $anggota): void
    {
        $this->anggota = $anggota->load([
            'fakultas:id,nama,singkatan',
            'keanggotaan' => fn ($q) => $q->with(['periode:id,nama,slug,mulai,is_aktif', 'komisi:id,nama,singkatan,slug']),
        ]);

        abort_if($this->anggota->keanggotaan->isEmpty(), 404);
    }

    public function render()
    {
        $jejak = $this->anggota->keanggotaan->sortByDesc(fn ($k) => $k->periode->mulai)->values();
        $sekarang = $jejak->firstWhere(fn ($k) => $k->periode->is_aktif) ?? $jejak->first();

        // Urutan panggung pada periode yang sama (untuk tombol sebelumnya/berikutnya).
        $urutan = Keanggotaan::query()
            ->where('periode_id', $sekarang->periode_id)
            ->with('anggota:id,nama,slug,foto_path')
            ->get()
            ->sortBy(fn (Keanggotaan $k) => [$k->jabatan->bobot(), $k->komisi_id, $k->urutan])
            ->values();
        $posisi = $urutan->search(fn ($k) => $k->anggota_id === $this->anggota->id);

        $tim = $urutan->filter(fn ($k) => $k->anggota_id !== $this->anggota->id
            && ($sekarang->komisi_id ? $k->komisi_id === $sekarang->komisi_id : $k->komisi_id === null))
            ->values();

        return view('livewire.pengurus.tampil', [
            'sekarang' => $sekarang,
            'jejak' => $jejak,
            'tim' => $tim,
            'sebelumnya' => $posisi !== false ? $urutan->get(($posisi - 1 + $urutan->count()) % $urutan->count()) : null,
            'berikutnya' => $posisi !== false ? $urutan->get(($posisi + 1) % $urutan->count()) : null,
            'nomor' => $posisi !== false ? $posisi + 1 : null,
            'total' => $urutan->count(),
        ])->layoutData([
            'title' => $this->anggota->nama.' · '.$sekarang->jabatan->label(),
            'description' => $this->anggota->kutipan ?: ($this->anggota->bio ?: $this->anggota->nama.', pengurus Senat Mahasiswa.'),
            'image' => $this->anggota->foto_url,
            'type' => 'profile',
        ]);
    }
}
