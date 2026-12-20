<?php

namespace App\Livewire\Galeri;

use App\Models\Galeri;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.app')]
class Tampil extends Component
{
    public Galeri $galeri;

    public function mount(Galeri $galeri): void
    {
        abort_unless($galeri->published_at && $galeri->published_at->lte(now()), 404);
        $this->galeri = $galeri->load(['foto', 'sidang:id,judul,slug']);
    }

    public function render()
    {
        return view('livewire.galeri.tampil')->layoutData([
            'title' => $this->galeri->judul,
            'description' => $this->galeri->deskripsi ?: 'Dokumentasi '.$this->galeri->judul.'.',
            'image' => $this->galeri->foto->first()?->url,
        ]);
    }
}
