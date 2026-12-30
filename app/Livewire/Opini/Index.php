<?php

namespace App\Livewire\Opini;

use App\Models\Opini;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.app')]
class Index extends Component
{
    use WithPagination;

    public const KOLOM = ['id', 'judul', 'slug', 'penulis', 'keterangan_penulis', 'kategori', 'ringkasan', 'isi', 'foto_path', 'published_at'];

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

    public function render()
    {
        return view('livewire.opini.index', [
            'daftar' => Opini::query()->terbit()->cari($this->q)
                ->when($this->kategori !== '', fn ($q) => $q->where('kategori', $this->kategori))
                ->latest('published_at')->paginate(12, self::KOLOM),
            'opsiKategori' => Opini::query()->terbit()->whereNotNull('kategori')->distinct()->orderBy('kategori')->pluck('kategori'),
            'jumlahPenulis' => Opini::query()->terbit()->distinct()->count('penulis'),
        ])->layoutData([
            'title' => 'Rubrik Opini',
            'description' => 'Pandangan kritis mahasiswa Fakultas Syariah dan Hukum tentang isu hukum, sosial, keagamaan, dan kehidupan kampus.',
        ]);
    }
}
