<?php

namespace App\Livewire\Pengawasan;

use App\Enums\JenisLaporan;
use App\Enums\StatusProker;
use App\Models\LaporanKinerja;
use App\Models\PengawasanProker;
use App\Models\Periode;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('components.layouts.app')]
class Index extends Component
{
    #[Url(except: '')]
    public string $periode = '';

    #[Url(except: '')]
    public string $status = '';

    #[Url(except: '')]
    public string $q = '';

    #[Computed]
    public function daftarPeriode()
    {
        return Periode::query()->orderByDesc('mulai')->get(['id', 'nama', 'slug', 'is_aktif']);
    }

    #[Computed]
    public function periodeTerpilih(): ?Periode
    {
        return $this->daftarPeriode->firstWhere('slug', $this->periode)
            ?? $this->daftarPeriode->firstWhere('is_aktif', true)
            ?? $this->daftarPeriode->first();
    }

    public function setStatus(string $s): void
    {
        $this->status = $this->status === $s ? '' : $s;
    }

    public function render()
    {
        $periode = $this->periodeTerpilih;

        $semua = $periode
            ? PengawasanProker::query()->where('periode_id', $periode->id)->orderBy('bidang')->orderBy('nama_program')->get()
            : collect();

        $rekap = collect(StatusProker::cases())->mapWithKeys(fn ($s) => [$s->value => $semua->where('status', $s)->count()]);

        $proker = $semua
            ->when(StatusProker::tryFrom($this->status), fn ($c, $s) => $c->where('status', $s))
            ->when(trim($this->q) !== '', fn ($c) => $c->filter(fn ($p) => str_contains(mb_strtolower($p->nama_program.' '.$p->bidang), mb_strtolower(trim($this->q)))));

        $laporan = $periode
            ? LaporanKinerja::query()->terbit()->where('periode_id', $periode->id)->orderByDesc('published_at')->get()
            : collect();

        return view('livewire.pengawasan.index', [
            'periodeAktif' => $periode,
            'proker' => $proker->values(),
            'rekap' => $rekap,
            'total' => $semua->count(),
            'rataProgres' => $semua->count() ? (int) round($semua->avg('progres')) : 0,
            'perBidang' => $semua->groupBy(fn ($p) => $p->bidang ?: 'Lainnya')->map(fn ($g) => (int) round($g->avg('progres')))->sortDesc(),
            'laporan' => $laporan->groupBy(fn ($l) => $l->jenis->value),
            'jenisLaporan' => JenisLaporan::cases(),
        ])->layoutData([
            'title' => 'Pengawasan & Laporan Kinerja',
            'description' => 'Hasil pengawasan SEMA terhadap program kerja eksekutif mahasiswa, laporan kinerja SEMA per periode, dan dokumen akuntabilitas (LPJ).',
        ]);
    }
}
