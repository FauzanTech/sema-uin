<?php

namespace App\Livewire\Regulasi;

use App\Models\Regulasi;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.app')]
class Tampil extends Component
{
    public Regulasi $regulasi;

    public function mount(Regulasi $regulasi): void
    {
        abort_unless(Regulasi::query()->publik()->whereKey($regulasi->id)->exists(), 404);

        $this->regulasi = $regulasi->load([
            'komisi:id,nama,singkatan,slug',
            'sidang:id,judul,slug,mulai_at',
            'versi:id,regulasi_id,nomor_versi,file_size,jumlah_halaman,catatan_perubahan,is_terkini,file_sha256,created_at',
            'terkait' => fn ($q) => $q->publik()->select('regulasi.id', 'regulasi.judul', 'regulasi.slug', 'regulasi.nomor', 'regulasi.status', 'regulasi.jenis'),
            'dirujukOleh' => fn ($q) => $q->publik()->select('regulasi.id', 'regulasi.judul', 'regulasi.slug', 'regulasi.nomor', 'regulasi.status', 'regulasi.jenis'),
        ]);
    }

    public function render()
    {
        $serupa = Regulasi::query()->publik()
            ->where('jenis', $this->regulasi->jenis)
            ->whereKeyNot($this->regulasi->id)
            ->latest('published_at')->limit(4)
            ->get(['id', 'judul', 'slug', 'nomor', 'status', 'jenis']);

        return view('livewire.regulasi.tampil', [
            'terkini' => $this->regulasi->versi->firstWhere('is_terkini', true),
            'serupa' => $serupa,
        ])->layoutData([
            'title' => $this->regulasi->judul,
            'description' => $this->regulasi->ringkasan,
            'type' => 'article',
        ]);
    }
}
