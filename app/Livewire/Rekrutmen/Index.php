<?php

namespace App\Livewire\Rekrutmen;

use App\Models\Rekrutmen;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.app')]
class Index extends Component
{
    public function render()
    {
        $semua = Rekrutmen::query()->with('periode:id,nama')->withCount('pendaftar')->orderByDesc('buka_at')->get();

        return view('livewire.rekrutmen.index', [
            'buka' => $semua->filter->isBuka()->values(),
            'segera' => $semua->filter->belumDibuka()->sortBy('buka_at')->values(),
            'selesai' => $semua->filter(fn ($r) => now()->gt($r->tutup_at))->take(6)->values(),
        ])->layoutData([
            'title' => 'Open Recruitment',
            'description' => 'Bergabung bersama Senat Mahasiswa: informasi pendaftaran anggota, jadwal seleksi, dan formulir daftar online.',
        ]);
    }
}
