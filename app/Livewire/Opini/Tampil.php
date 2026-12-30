<?php

namespace App\Livewire\Opini;

use App\Models\Opini;
use App\Support\Html;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.app')]
class Tampil extends Component
{
    public Opini $opini;

    public function mount(Opini $opini): void
    {
        abort_unless(Opini::query()->terbit()->whereKey($opini->id)->exists(), 404);

        $this->opini = $opini;

        $kunci = 'dibaca.opini.'.$opini->id;
        if (! session()->has($kunci)) {
            session()->put($kunci, true);
            Opini::query()->whereKey($opini->id)->increment('dibaca');
        }
    }

    public function render()
    {
        $lain = Opini::query()->terbit()->whereKeyNot($this->opini->id);

        return view('livewire.opini.tampil', [
            'isiAman' => Html::bersihkan($this->opini->isi),
            'terbaru' => $lain->clone()->latest('published_at')->limit(3)->get(Index::KOLOM),
            'sepenulis' => $lain->clone()->where('penulis', $this->opini->penulis)->latest('published_at')->limit(4)->get(['id', 'judul', 'slug', 'published_at']),
        ])->layoutData([
            'title' => $this->opini->judul,
            'description' => $this->opini->ringkasanAtauPotongan(155),
            'image' => $this->opini->foto_url,
            'type' => 'article',
        ]);
    }
}
