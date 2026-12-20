<?php

namespace App\Livewire\Sidang;

use App\Models\Sidang;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.app')]
class Tampil extends Component
{
    public Sidang $sidang;

    public function mount(Sidang $sidang): void
    {
        abort_unless($sidang->published_at && $sidang->published_at->lte(now()), 404);

        $this->sidang = $sidang->load([
            'periode:id,nama',
            'komisi:id,nama,singkatan,slug',
            'notulensi' => fn ($q) => $q->terbit(),
            'regulasi' => fn ($q) => $q->publik()->select('id', 'sidang_id', 'judul', 'slug', 'nomor', 'status', 'jenis'),
            'galeri' => fn ($q) => $q->terbit()->with('sampul')->select('id', 'sidang_id', 'judul', 'slug', 'tanggal'),
        ]);
    }

    public function render()
    {
        $lain = Sidang::query()->terbit()->whereKeyNot($this->sidang->id)
            ->where('mulai_at', '>=', now()->startOfDay())->orderBy('mulai_at')->limit(3)
            ->get(['id', 'judul', 'slug', 'mulai_at', 'lokasi', 'jenis', 'status']);

        return view('livewire.sidang.tampil', ['lain' => $lain])->layoutData([
            'title' => $this->sidang->judul,
            'description' => $this->sidang->jenis->label().' · '.$this->sidang->mulai_at->translatedFormat('l, d F Y').' · '.$this->sidang->lokasi,
            'type' => 'article',
        ]);
    }
}
