<?php

namespace App\Livewire\Aspirasi;

use App\Actions\Aspirasi\KirimAspirasi;
use App\Livewire\Forms\AspirasiForm;
use App\Models\Fakultas;
use App\Models\KategoriAspirasi;
use App\Services\AnonymityHasher;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithFileUploads;

/**
 * Kotak Aspirasi (stepper 3 langkah).
 *
 * Throttle: 3 kiriman/jam/perangkat. Kunci limiter = HMAC IP (AnonymityHasher),
 * hanya hidup di cache. Honeypot "situs_web": bila terisi, kiriman dibuang
 * tetapi tetap tampak sukses agar bot tidak belajar.
 */
#[Layout('components.layouts.app')]
class Kirim extends Component
{
    use WithFileUploads;

    public const BATAS_PER_JAM = 3;

    public AspirasiForm $form;

    public int $langkah = 1;

    /** Honeypot. */
    public string $situs_web = '';

    #[Locked]
    public ?string $kodeTiket = null;

    public function updated(string $properti): void
    {
        if (! str_starts_with($properti, 'form.')) {
            return;
        }

        $field = Str::after($properti, 'form.');

        // Mengubah mode anonim mengosongkan identitas & error terkait.
        if ($field === 'is_anonim') {
            if ($this->form->is_anonim) {
                $this->form->reset('nama_pengirim', 'email_pengirim', 'nim_pengirim', 'no_hp_pengirim', 'angkatan_pengirim');
            }
            $this->resetValidation(['form.nama_pengirim', 'form.email_pengirim', 'form.nim_pengirim', 'form.no_hp_pengirim', 'form.angkatan_pengirim']);

            return;
        }

        $kunci = str_starts_with($field, 'lampiran') ? ['lampiran', 'lampiran.*'] : [$field];
        $this->validate($this->form->aturanUntuk($kunci), $this->form->pesanBerawalan(), $this->form->atributBerawalan());
    }

    public function pilihKategori(int $id): void
    {
        $this->form->kategori_id = $id;
        $this->resetValidation('form.kategori_id');
    }

    public function lanjut(): void
    {
        $this->validasiLangkah($this->langkah);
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
        // Hanya boleh mundur lewat stepper; maju harus lewat validasi.
        if ($n >= 1 && $n < $this->langkah) {
            $this->langkah = $n;
            $this->dispatch('langkah-berubah');
        }
    }

    public function hapusLampiran(int $indeks): void
    {
        $lampiran = $this->form->lampiran;
        unset($lampiran[$indeks]);
        $this->form->lampiran = array_values($lampiran);
    }

    public function kirim(KirimAspirasi $aksi, AnonymityHasher $hasher): void
    {
        $kunciLimiter = 'aspirasi:'.$hasher->perangkat();

        if (RateLimiter::tooManyAttempts($kunciLimiter, self::BATAS_PER_JAM)) {
            $menit = (int) ceil(RateLimiter::availableIn($kunciLimiter) / 60);
            $this->addError('form', "Kamu sudah mengirim beberapa aspirasi dalam satu jam terakhir. Coba lagi sekitar {$menit} menit lagi.");

            return;
        }

        foreach (array_keys(AspirasiForm::LANGKAH) as $n) {
            $this->validasiLangkah($n);
        }

        RateLimiter::hit($kunciLimiter, 3600);

        if ($this->situs_web !== '') {
            // Bot: pura-pura sukses, tidak menyimpan apa pun.
            $this->kodeTiket = 'ASP-'.now()->format('y').'-'.Str::upper(Str::random(6));
            $this->form->reset();

            return;
        }

        $aspirasi = $aksi->handle($this->form->data(), $this->form->lampiran);

        $this->kodeTiket = $aspirasi->kode_tiket;
        $this->form->reset();
        $this->langkah = 1;
    }

    public function kirimLagi(): void
    {
        $this->reset('kodeTiket', 'langkah', 'situs_web');
        $this->form->reset();
    }

    #[Computed]
    public function kategori()
    {
        return KategoriAspirasi::query()
            ->where('is_aktif', true)
            ->with('komisiDefault:id,nama,singkatan')
            ->orderBy('id')
            ->get(['id', 'nama', 'slug', 'komisi_default_id']);
    }

    #[Computed]
    public function fakultas()
    {
        return Fakultas::query()->orderBy('nama')->pluck('nama', 'id');
    }

    private function validasiLangkah(int $n): void
    {
        $this->validate(
            $this->form->aturanUntuk(AspirasiForm::LANGKAH[$n]),
            $this->form->pesanBerawalan(),
            $this->form->atributBerawalan(),
        );
    }

    public function render()
    {
        return view('livewire.aspirasi.kirim')->layoutData([
            'title' => 'Kirim Aspirasi',
            'description' => 'Sampaikan keluhan, kritik, atau usulan untuk kampus secara anonim. Dapatkan kode tiket untuk memantau prosesnya sampai tuntas.',
        ]);
    }
}
