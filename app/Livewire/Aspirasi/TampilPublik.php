<?php

namespace App\Livewire\Aspirasi;

use App\Models\Aspirasi;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.app')]
class TampilPublik extends Component
{
    public Aspirasi $aspirasi;

    public function mount(string $publicId): void
    {
        // Hanya aspirasi yang ditandai publik; sisanya 404 (bukan 403) agar keberadaannya tidak bocor.
        $this->aspirasi = Aspirasi::query()
            ->publik()
            ->where('public_id', $publicId)
            ->with(['kategori:id,nama,slug', 'fakultas:id,nama,singkatan', 'komisi:id,nama,singkatan,slug', 'riwayatStatus', 'tanggapanPublik'])
            ->firstOrFail();
    }

    public function render()
    {
        $terkait = Aspirasi::query()
            ->publik()
            ->whereKeyNot($this->aspirasi->id)
            ->where('kategori_id', $this->aspirasi->kategori_id)
            ->with(['kategori:id,nama', 'fakultas:id,singkatan', 'komisi:id,singkatan'])
            ->latest('status_changed_at')
            ->limit(3)
            ->get();

        return view('livewire.aspirasi.tampil-publik', ['terkait' => $terkait])->layoutData([
            'title' => $this->aspirasi->judul,
            'description' => Str::limit($this->aspirasi->ringkasan_publik, 155),
            'type' => 'article',
        ]);
    }
}
