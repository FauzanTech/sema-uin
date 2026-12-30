<?php

namespace App\Livewire\Forms;

use Illuminate\Validation\Rule;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\Form;

/**
 * Form Object Kotak Aspirasi. Aturan dikelompokkan per langkah supaya
 * stepper bisa memvalidasi satu langkah sebelum lanjut.
 */
class AspirasiForm extends Form
{
    public ?int $kategori_id = null;

    public ?int $fakultas_id = null;

    public string $judul = '';

    public string $isi = '';

    /** @var array<int, TemporaryUploadedFile> */
    public array $lampiran = [];

    public bool $is_anonim = true;

    public string $nama_pengirim = '';

    public string $email_pengirim = '';

    public string $nim_pengirim = '';

    public string $no_hp_pengirim = '';

    public ?int $angkatan_pengirim = null;

    public bool $setuju = false;

    public const LANGKAH = [
        1 => ['kategori_id', 'fakultas_id'],
        2 => ['judul', 'isi', 'lampiran', 'lampiran.*'],
        3 => ['is_anonim', 'nama_pengirim', 'email_pengirim', 'nim_pengirim', 'no_hp_pengirim', 'angkatan_pengirim', 'setuju'],
    ];

    public function aturan(): array
    {
        $identitas = $this->is_anonim ? ['nullable'] : ['required'];

        return [
            'kategori_id' => ['required', 'integer', Rule::exists('kategori_aspirasi', 'id')->where('is_aktif', true)],
            'fakultas_id' => ['nullable', 'integer', Rule::exists('fakultas', 'id')],
            'judul' => ['required', 'string', 'min:10', 'max:120'],
            'isi' => ['required', 'string', 'min:30', 'max:3000'],
            'lampiran' => ['array', 'max:3'],
            'lampiran.*' => ['file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:'.config('sema.upload.lampiran_aspirasi')],
            'is_anonim' => ['boolean'],
            'nama_pengirim' => [...$identitas, 'string', 'max:100'],
            'email_pengirim' => ['nullable', 'email:rfc', 'max:120'],
            'nim_pengirim' => [...$identitas, 'string', 'regex:/^[0-9A-Za-z.\-]{5,30}$/'],
            'no_hp_pengirim' => ['nullable', 'regex:/^(\+62|62|0)8[0-9]{7,12}$/'],
            'angkatan_pengirim' => ['nullable', 'integer', 'between:2000,'.now()->year],
            'setuju' => ['accepted'],
        ];
    }

    public function atribut(): array
    {
        return [
            'kategori_id' => 'kategori',
            'fakultas_id' => 'program studi',
            'judul' => 'judul aspirasi',
            'isi' => 'isi aspirasi',
            'lampiran' => 'lampiran',
            'lampiran.*' => 'lampiran',
            'nama_pengirim' => 'nama',
            'email_pengirim' => 'email',
            'nim_pengirim' => 'NIM',
            'no_hp_pengirim' => 'nomor HP',
            'angkatan_pengirim' => 'tahun angkatan',
            'setuju' => 'pernyataan',
        ];
    }

    public function pesan(): array
    {
        return [
            'kategori_id.required' => 'Pilih satu kategori supaya aspirasimu sampai ke komisi yang tepat.',
            'judul.min' => 'Judul minimal :min karakter. Buat singkat tapi jelas, mis. "Wi-Fi perpustakaan sering putus".',
            'isi.min' => 'Ceritakan sedikit lebih detail (minimal :min karakter): apa, di mana, sejak kapan.',
            'lampiran.max' => 'Maksimal 3 lampiran.',
            'lampiran.*.mimes' => 'Lampiran harus berupa gambar (JPG, PNG, WebP) atau PDF.',
            'lampiran.*.max' => 'Ukuran tiap lampiran maksimal 5 MB.',
            'nama_pengirim.required' => 'Isi nama, atau aktifkan mode anonim.',
            'nim_pengirim.required' => 'Isi NIM, atau aktifkan mode anonim.',
            'nim_pengirim.regex' => 'Format NIM tidak valid.',
            'no_hp_pengirim.regex' => 'Gunakan nomor HP Indonesia, mis. 081234567890.',
            'setuju.accepted' => 'Centang pernyataan ini untuk mengirim.',
        ];
    }

    /** Aturan berawalan "form." untuk divalidasi dari komponen. */
    public function aturanUntuk(array $field): array
    {
        return collect($this->aturan())
            ->only($field)
            ->mapWithKeys(fn ($r, $k) => ["form.{$k}" => $r])
            ->all();
    }

    public function atributBerawalan(): array
    {
        return collect($this->atribut())->mapWithKeys(fn ($v, $k) => ["form.{$k}" => $v])->all();
    }

    public function pesanBerawalan(): array
    {
        return collect($this->pesan())->mapWithKeys(fn ($v, $k) => ["form.{$k}" => $v])->all();
    }

    public function data(): array
    {
        return [
            'kategori_id' => $this->kategori_id,
            'fakultas_id' => $this->fakultas_id,
            'judul' => $this->judul,
            'isi' => $this->isi,
            'is_anonim' => $this->is_anonim,
            'nama_pengirim' => $this->nama_pengirim,
            'email_pengirim' => $this->email_pengirim,
            'nim_pengirim' => $this->nim_pengirim,
            'no_hp_pengirim' => $this->no_hp_pengirim,
            'angkatan_pengirim' => $this->angkatan_pengirim,
        ];
    }
}
