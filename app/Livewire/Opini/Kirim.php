<?php

namespace App\Livewire\Opini;

use App\Actions\Opini\KirimOpini;
use App\Livewire\Forms\OpiniForm;
use App\Services\AnonymityHasher;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('components.layouts.app')]
class Kirim extends Component
{
    use WithFileUploads;

    public const BATAS_PER_JAM = 3;

    public OpiniForm $form;

    /** Honeypot. */
    public string $situs_web = '';

    public bool $terkirim = false;

    public function updated(string $properti): void
    {
        if (str_starts_with($properti, 'form.') && $properti !== 'form.setuju') {
            $this->form->validateOnly(substr($properti, 5));
        }
    }

    public function hapus(string $berkas): void
    {
        if (in_array($berkas, ['naskah', 'foto'], true)) {
            $this->form->{$berkas} = null;
        }
    }

    public function kirim(KirimOpini $aksi, AnonymityHasher $hasher): void
    {
        $kunci = 'opini:'.$hasher->perangkat();

        if (RateLimiter::tooManyAttempts($kunci, self::BATAS_PER_JAM)) {
            $this->addError('form', 'Kamu sudah mengirim beberapa opini. Coba lagi dalam satu jam.');

            return;
        }

        $this->form->validate();
        RateLimiter::hit($kunci, 3600);

        if ($this->situs_web === '') {
            $aksi->handle($this->form->except('naskah', 'foto', 'setuju'), $this->form->naskah, $this->form->foto);
        }

        $this->form->reset();
        $this->terkirim = true;
    }

    public function render()
    {
        return view('livewire.opini.kirim')->layoutData([
            'title' => 'Kirim Opini',
            'description' => 'Bagikan pemikiranmu lewat Rubrik Opini SEMA-FSH UINAM. Tulis langsung atau unggah naskah, redaksi akan meninjaunya.',
        ]);
    }
}
