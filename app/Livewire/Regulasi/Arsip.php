<?php

namespace App\Livewire\Regulasi;

use App\Enums\JenisRegulasi;
use App\Enums\StatusRegulasi;
use App\Models\Regulasi;
use Illuminate\Support\Facades\Cache;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

/**
 * Arsip produk hukum. Filter disimpan di URL (#[Url]) sehingga hasil
 * pencarian bisa dibagikan, mis. /regulasi?jenis=peraturan&status=berlaku.
 */
#[Layout('components.layouts.app')]
class Arsip extends Component
{
    use WithPagination;

    #[Url(except: '')]
    public string $q = '';

    #[Url(except: '')]
    public string $jenis = '';

    #[Url(except: '')]
    public string $tahun = '';

    #[Url(except: '')]
    public string $status = '';

    #[Url(except: 'terbaru')]
    public string $urut = 'terbaru';

    public function updated(string $properti): void
    {
        if (in_array($properti, ['q', 'jenis', 'tahun', 'status', 'urut'], true)) {
            $this->resetPage();
        }
    }

    public function setJenis(string $jenis): void
    {
        $this->jenis = $this->jenis === $jenis ? '' : $jenis;
        $this->resetPage();
    }

    public function bersihkan(): void
    {
        $this->reset('q', 'jenis', 'tahun', 'status', 'urut');
        $this->resetPage();
    }

    #[Computed]
    public function daftarTahun()
    {
        return Cache::remember('regulasi.tahun', 3600, fn () => Regulasi::query()->publik()
            ->select('tahun')->distinct()->orderByDesc('tahun')->pluck('tahun'));
    }

    /** Hitungan per status untuk "pipa legislasi". */
    #[Computed]
    public function hitungStatus(): array
    {
        return Cache::remember('regulasi.hitung-status', 600, fn () => Regulasi::query()->publik()
            ->selectRaw('status, count(*) as jumlah')->groupBy('status')->pluck('jumlah', 'status')->all());
    }

    #[Computed]
    public function hitungJenis(): array
    {
        return Cache::remember('regulasi.hitung-jenis', 600, fn () => Regulasi::query()->publik()
            ->selectRaw('jenis, count(*) as jumlah')->groupBy('jenis')->pluck('jumlah', 'jenis')->all());
    }

    public function render()
    {
        $daftar = Regulasi::query()
            ->publik()
            ->cari($this->q)
            ->when(JenisRegulasi::tryFrom($this->jenis), fn ($q, $j) => $q->where('jenis', $j))
            ->when(StatusRegulasi::tryFrom($this->status), fn ($q, $s) => $q->where('status', $s))
            ->when(ctype_digit($this->tahun), fn ($q) => $q->where('tahun', (int) $this->tahun))
            ->with(['komisi:id,singkatan', 'versiTerkini:id,regulasi_id,file_size,jumlah_halaman'])
            ->when($this->urut === 'judul', fn ($q) => $q->orderBy('judul'), fn ($q) => $q->orderByDesc('tanggal_ditetapkan')->orderByDesc('published_at'))
            ->paginate(10);

        return view('livewire.regulasi.arsip', ['daftar' => $daftar])->layoutData([
            'title' => 'Law & Track',
            'description' => 'Arsip undang-undang, keputusan rektor dan dekan, surat edaran, pedoman, dan produk hukum SEMA-FSH UINAM. Cari, baca, dan unduh PDF-nya.',
        ]);
    }
}
