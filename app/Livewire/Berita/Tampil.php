<?php

namespace App\Livewire\Berita;

use App\Models\Berita;
use App\Support\Html;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.app')]
class Tampil extends Component
{
    public Berita $berita;

    public function mount(Berita $berita): void
    {
        abort_unless(Berita::query()->terbit()->whereKey($berita->id)->exists(), 404);

        $this->berita = $berita->load('penulis:id,name');

        // Hitung pembaca sekali per sesi tanpa menyimpan data pengunjung.
        $kunci = 'dibaca.berita.'.$berita->id;
        if (! session()->has($kunci)) {
            session()->put($kunci, true);
            Berita::query()->whereKey($berita->id)->increment('dibaca');
        }
    }

    public function render()
    {
        $terkait = Berita::query()->terbit()->whereKeyNot($this->berita->id)
            ->where('kategori', $this->berita->kategori)
            ->latest('published_at')->limit(3)
            ->get(['id', 'judul', 'slug', 'kategori', 'ringkasan', 'isi', 'cover_path', 'cover_alt', 'published_at']);

        return view('livewire.berita.tampil', [
            'terkait' => $terkait,
            'isiAman' => Html::bersihkan($this->berita->isi),
        ])->layoutData([
            'title' => $this->berita->judul,
            'description' => $this->berita->ringkasanAtauPotongan(155),
            'image' => $this->berita->cover_url,
            'type' => 'article',
        ]);
    }
}
