<?php

namespace App\Livewire\Forms;

use Illuminate\Validation\Rule;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\Form;

class PendaftaranForm extends Form
{
    public string $nama = '';

    public string $nim = '';

    public string $email = '';

    public string $no_hp = '';

    public ?int $fakultas_id = null;

    public string $prodi = '';

    public ?int $angkatan = null;

    public ?int $pilihan_komisi_1_id = null;

    public ?int $pilihan_komisi_2_id = null;

    public string $motivasi = '';

    public string $pengalaman = '';

    /** @var TemporaryUploadedFile|null */
    public $cv = null;

    public bool $setuju = false;

    public const LANGKAH = [
        1 => ['nama', 'nim', 'email', 'no_hp', 'fakultas_id', 'prodi', 'angkatan'],
        2 => ['pilihan_komisi_1_id', 'pilihan_komisi_2_id', 'motivasi', 'pengalaman'],
        3 => ['cv', 'setuju'],
    ];

    public function aturan(): array
    {
        return [
            'nama' => ['required', 'string', 'max:100'],
            'nim' => ['required', 'regex:/^[0-9A-Za-z.\-]{5,30}$/'],
            'email' => ['required', 'email:rfc', 'max:120'],
            'no_hp' => ['required', 'regex:/^(\+62|62|0)8[0-9]{7,12}$/'],
            'fakultas_id' => ['required', 'integer', Rule::exists('fakultas', 'id')],
            'prodi' => ['nullable', 'string', 'max:100'],
            'angkatan' => ['required', 'integer', 'between:'.(now()->year - 7).','.now()->year],
            'pilihan_komisi_1_id' => ['required', 'integer', Rule::exists('komisi', 'id')],
            'pilihan_komisi_2_id' => ['nullable', 'integer', Rule::exists('komisi', 'id'), 'different:form.pilihan_komisi_1_id'],
            'motivasi' => ['required', 'string', 'min:50', 'max:1500'],
            'pengalaman' => ['nullable', 'string', 'max:1500'],
            'cv' => ['nullable', 'file', 'mimes:pdf', 'max:'.config('sema.upload.cv')],
            'setuju' => ['accepted'],
        ];
    }

    public function atribut(): array
    {
        return [
            'nama' => 'nama', 'nim' => 'NIM', 'email' => 'email', 'no_hp' => 'nomor WhatsApp',
            'fakultas_id' => 'program studi', 'prodi' => 'program studi', 'angkatan' => 'angkatan',
            'pilihan_komisi_1_id' => 'pilihan komisi pertama', 'pilihan_komisi_2_id' => 'pilihan komisi kedua',
            'motivasi' => 'motivasi', 'pengalaman' => 'pengalaman', 'cv' => 'CV', 'setuju' => 'pernyataan',
        ];
    }

    public function pesan(): array
    {
        return [
            'no_hp.regex' => 'Gunakan nomor HP Indonesia, mis. 081234567890.',
            'nim.regex' => 'Format NIM tidak valid.',
            'pilihan_komisi_2_id.different' => 'Pilihan kedua harus berbeda dari pilihan pertama.',
            'motivasi.min' => 'Ceritakan motivasimu minimal :min karakter.',
            'cv.mimes' => 'CV harus berformat PDF.',
            'setuju.accepted' => 'Centang pernyataan ini untuk mendaftar.',
        ];
    }

    public function aturanUntuk(array $field): array
    {
        return collect($this->aturan())->only($field)->mapWithKeys(fn ($r, $k) => ["form.{$k}" => $r])->all();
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
        return $this->except('cv', 'setuju');
    }
}
