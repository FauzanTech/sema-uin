<?php

namespace App\Livewire\Rekrutmen;

use App\Actions\Rekrutmen\DaftarRekrutmen;
use App\Livewire\Forms\PendaftaranForm;
use App\Models\Fakultas;
use App\Models\Komisi;
use App\Models\Rekrutmen;
use App\Services\AnonymityHasher;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithFileUploads;

/** Formulir pendaftaran multi-step: data diri → pilihan & motivasi → berkas & konfirmasi. */
#[Layout('components.layouts.app')]
class Daftar extends Component
{
    use WithFileUploads;

    public const BATAS_PER_JAM = 5;

    public Rekrutmen $rekrutmen;

    public PendaftaranForm $form;

    public int $langkah = 1;

    public string $situs_web = '';

    #[Locked]
    public ?string $kodePendaftaran = null;

    public function updated(string $properti): void
    {
        if (str_starts_with($properti, 'form.') && $properti !== 'form.setuju') {
            $field = Str::after($properti, 'form.');
            $this->validate($this->form->aturanUntuk([$field]), $this->form->pesanBerawalan(), $this->form->atributBerawalan());
        }
    }

    public function lanjut(): void
    {
        $this->validasi($this->langkah);
        $this->langkah = min(3, $this->langkah + 1);
        $this->dispatch('langkah-berubah');
    }

    public function kembali(): void
    {
        $this->langkah = max(1, $this->langkah - 1);
        $this->dispatch('langkah-berubah');
    }

    public function keLangkah(int $n): void
    {
        if ($n >= 1 && $n < $this->langkah) {
            $this->langkah = $n;
        }
    }

    public function daftar(DaftarRekrutmen $aksi, AnonymityHasher $hasher): void
    {
        $kunci = 'rekrutmen:'.$hasher->perangkat();

        if (RateLimiter::tooManyAttempts($kunci, self::BATAS_PER_JAM)) {
            $this->addError('form', 'Terlalu banyak percobaan pendaftaran. Coba lagi nanti.');

            return;
        }

        foreach (array_keys(PendaftaranForm::LANGKAH) as $n) {
            $this->validasi($n);
        }

        RateLimiter::hit($kunci, 3600);

        if ($this->situs_web !== '') {
            $this->kodePendaftaran = 'REK-'.Str::upper(Str::random(6));

            return;
        }

        $pendaftar = $aksi->handle($this->rekrutmen, $this->form->data(), $this->form->cv);
        $this->kodePendaftaran = $pendaftar->kode;
        $this->form->reset();
    }

    #[Computed]
    public function fakultas()
    {
        return Fakultas::query()->orderBy('nama')->pluck('nama', 'id');
    }

    #[Computed]
    public function komisi()
    {
        return Komisi::query()->orderBy('urutan')->get(['id', 'nama', 'singkatan', 'deskripsi']);
    }

    private function validasi(int $n): void
    {
        $this->validate($this->form->aturanUntuk(PendaftaranForm::LANGKAH[$n]), $this->form->pesanBerawalan(), $this->form->atributBerawalan());
    }

    public function render()
    {
        return view('livewire.rekrutmen.daftar')->layoutData([
            'title' => 'Daftar: '.$this->rekrutmen->judul,
            'description' => $this->rekrutmen->ringkasan,
            'noindex' => true,
        ]);
    }
}
