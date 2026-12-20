<?php

namespace App\Livewire\Galeri;

use App\Models\Galeri;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.app')]
class Index extends Component
{
    use WithPagination;

    public function render()
    {
        return view('livewire.galeri.index', [
            'daftar' => Galeri::query()->terbit()->with('sampul')->withCount('foto')->latest('tanggal')->paginate(12),
        ])->layoutData([
            'title' => 'Galeri',
            'description' => 'Dokumentasi sidang, rapat dengar pendapat, dan kegiatan Senat Mahasiswa.',
        ]);
    }
}
