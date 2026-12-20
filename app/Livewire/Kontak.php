<?php

namespace App\Livewire;

use App\Livewire\Forms\KontakForm;
use App\Models\PesanKontak;
use App\Services\AnonymityHasher;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.app')]
class Kontak extends Component
{
    public const BATAS_PER_JAM = 5;

    public KontakForm $form;

    public string $situs_web = '';

    public bool $terkirim = false;

    public function kirim(AnonymityHasher $hasher): void
    {
        $kunci = 'kontak:'.$hasher->perangkat();

        if (RateLimiter::tooManyAttempts($kunci, self::BATAS_PER_JAM)) {
            $this->addError('form', 'Kamu sudah mengirim beberapa pesan. Coba lagi dalam satu jam.');

            return;
        }

        $this->form->validate();
        RateLimiter::hit($kunci, 3600);

        if ($this->situs_web === '') {
            PesanKontak::create([
                'nama' => strip_tags($this->form->nama),
                'email' => strtolower(trim($this->form->email)),
                'subjek' => strip_tags($this->form->subjek),
                'pesan' => strip_tags($this->form->pesan),
            ]);
        }

        $this->form->reset();
        $this->terkirim = true;
    }

    public function render()
    {
        return view('livewire.kontak', ['kontak' => config('sema.kontak'), 'sosial' => config('sema.sosial')])->layoutData([
            'title' => 'Kontak',
            'description' => 'Hubungi Senat Mahasiswa: alamat sekretariat, jam layanan, email, media sosial, dan formulir pesan.',
        ]);
    }
}
