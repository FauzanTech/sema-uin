<?php

namespace App\Livewire\Berita;

use App\Enums\KategoriBerita;
use App\Models\Berita;
use Illuminate\Support\Facades\Cache;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.app')]
class Index extends Component
{
    use WithPagination;

    #[Url(except: '')]
    public string $q = '';

    #[Url(except: '')]
    public string $kategori = '';

    public function updated(string $properti): void
    {
        if (in_array($properti, ['q', 'kategori'], true)) {
            $this->resetPage();
        }
    }

    public function setKategori(string $k): void
    {
        $this->kategori = $this->kategori === $k ? '' : $k;
        $this->resetPage();
    }

    /** Hanya kategori yang punya berita terbit. @return list<KategoriBerita> */
    private function opsiKategori(): array
    {
        $dipakai = Cache::remember('beranda.kategori-berita', 600, fn () => Berita::query()->terbit()->toBase()->distinct()->pluck('kategori')->all());

        return array_values(array_filter(KategoriBerita::cases(), fn ($k) => in_array($k->value, $dipakai, true)));
    }

    public function render()
    {
        $kolom = ['id', 'judul', 'slug', 'kategori', 'ringkasan', 'isi', 'cover_path', 'cover_alt', 'published_at', 'status'];
        $filterAktif = trim($this->q) !== '' || $this->kategori !== '';

        $utama = ! $filterAktif && $this->getPage() === 1
            ? Berita::query()->terbit()->latest('published_at')->first($kolom)
            : null;

        $daftar = Berita::query()
            ->terbit()
            ->cari($this->q)
            ->when(KategoriBerita::tryFrom($this->kategori), fn ($q, $k) => $q->where('kategori', $k))
            ->when($utama, fn ($q) => $q->whereKeyNot($utama->id))
            ->latest('published_at')
            ->paginate(9, $kolom);

        return view('livewire.berita.index', [
            'utama' => $utama,
            'daftar' => $daftar,
            'opsiKategori' => $this->opsiKategori(),
        ])->layoutData([
            'title' => 'Berita',
            'description' => 'Kabar kegiatan SEMA-FSH, himpunan mahasiswa, pengabdian, sidang, dan kerja sama di Fakultas Syariah dan Hukum UIN Alauddin Makassar.',
        ]);
    }
}
