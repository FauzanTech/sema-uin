<?php

namespace App\Livewire\Aspirasi;

use App\Enums\StatusAspirasi;
use App\Models\Aspirasi;
use App\Models\Fakultas;
use App\Models\KategoriAspirasi;
use Illuminate\Support\Facades\Cache;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.app')]
class Ditindaklanjuti extends Component
{
    use WithPagination;

    #[Url(as: 'kategori', except: '')]
    public string $kategori = '';

    #[Url(as: 'fakultas', except: '')]
    public string $fakultas = '';

    #[Url(as: 'status', except: '')]
    public string $status = '';

    #[Url(as: 'q', except: '')]
    public string $q = '';

    public function updated(string $properti): void
    {
        if (in_array($properti, ['kategori', 'fakultas', 'status', 'q'], true)) {
            $this->resetPage();
        }
    }

    public function setStatus(string $status): void
    {
        $this->status = $this->status === $status ? '' : $status;
        $this->resetPage();
    }

    public function bersihkan(): void
    {
        $this->reset('kategori', 'fakultas', 'status', 'q');
        $this->resetPage();
    }

    #[Computed]
    public function ringkasan(): array
    {
        return Cache::remember('aspirasi.publik.ringkasan', 600, fn () => [
            'total' => Aspirasi::query()->publik()->count(),
            'selesai' => Aspirasi::query()->publik()->where('status', StatusAspirasi::Selesai)->count(),
            'dikawal' => Aspirasi::query()->publik()->where('status', StatusAspirasi::Ditindaklanjuti)->count(),
        ]);
    }

    #[Computed]
    public function opsiKategori()
    {
        return KategoriAspirasi::query()->where('is_aktif', true)->orderBy('id')->pluck('nama', 'slug');
    }

    #[Computed]
    public function opsiFakultas()
    {
        return Fakultas::query()->orderBy('nama')->pluck('singkatan', 'slug');
    }

    public function render()
    {
        $daftar = Aspirasi::query()
            ->publik()
            ->with(['kategori:id,nama,slug', 'fakultas:id,singkatan', 'komisi:id,singkatan'])
            ->when($this->kategori, fn ($q) => $q->whereHas('kategori', fn ($k) => $k->where('slug', $this->kategori)))
            ->when($this->fakultas, fn ($q) => $q->whereHas('fakultas', fn ($f) => $f->where('slug', $this->fakultas)))
            ->when(StatusAspirasi::tryFrom($this->status), fn ($q, $s) => $q->where('status', $s))
            ->when(trim($this->q) !== '', fn ($q) => $q->where(fn ($w) => $w
                ->where('judul', 'like', '%'.trim($this->q).'%')
                ->orWhere('ringkasan_publik', 'like', '%'.trim($this->q).'%')))
            ->latest('status_changed_at')
            ->paginate(9);

        return view('livewire.aspirasi.ditindaklanjuti', ['daftar' => $daftar])->layoutData([
            'title' => 'Aspirasi yang Ditindaklanjuti',
            'description' => 'Daftar terbuka aspirasi mahasiswa yang sudah dikawal SEMA sampai ke pengambil keputusan, lengkap dengan status dan hasilnya.',
        ]);
    }
}
