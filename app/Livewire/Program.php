<?php

namespace App\Livewire;

use App\Models\Aspirasi;
use App\Models\Opini;
use Livewire\Attributes\Layout;
use Livewire\Component;

/** Pintu masuk Aspirasi & Opini (halaman "Program Kami" di situs lama). */
#[Layout('components.layouts.app')]
class Program extends Component
{
    public function render()
    {
        return view('livewire.program', [
            'jumlahOpini' => Opini::query()->terbit()->count(),
            'jumlahAspirasi' => Aspirasi::query()->publik()->count(),
        ])->layoutData([
            'title' => 'Program Kami',
            'description' => 'Sampaikan aspirasi atau opinimu, dan baca tanggapan serta tulisan mahasiswa lain.',
        ]);
    }
}
