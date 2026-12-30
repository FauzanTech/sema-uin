<?php

namespace App\Livewire\Forms;

use App\Models\Opini;
use Illuminate\Validation\Rule;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\Form;

class OpiniForm extends Form
{
    public string $penulis = '';

    public string $keterangan_penulis = '';

    public string $kontak_penulis = '';

    public string $judul = '';

    public string $kategori = '';

    public string $isi = '';

    /** @var TemporaryUploadedFile|null */
    public $naskah = null;

    /** @var TemporaryUploadedFile|null */
    public $foto = null;

    public bool $setuju = false;

    public function rules(): array
    {
        return [
            'penulis' => ['required', 'string', 'max:120'],
            'keterangan_penulis' => ['required', 'string', 'max:160'],
            'kontak_penulis' => ['nullable', 'string', 'max:120'],
            'judul' => ['required', 'string', 'min:10', 'max:200'],
            'kategori' => ['nullable', Rule::in(Opini::KATEGORI)],
            'isi' => ['nullable', 'required_without:naskah', 'string', 'min:300', 'max:30000'],
            'naskah' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'extensions:pdf,doc,docx', 'max:'.config('sema.upload.naskah')],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:'.config('sema.upload.gambar')],
            'setuju' => ['accepted'],
        ];
    }

    public function validationAttributes(): array
    {
        return [
            'penulis' => 'nama lengkap', 'keterangan_penulis' => 'jurusan / program studi', 'kontak_penulis' => 'kontak',
            'judul' => 'judul', 'isi' => 'isi opini', 'naskah' => 'naskah', 'foto' => 'foto', 'setuju' => 'pernyataan',
        ];
    }

    public function messages(): array
    {
        return [
            'isi.required_without' => 'Tulis opinimu di sini, atau unggah naskahnya.',
            'isi.min' => 'Opini minimal :min karakter. Kalau naskahnya sudah jadi, unggah saja filenya.',
            'naskah.mimes' => 'Naskah harus berupa PDF, DOC, atau DOCX.',
            'naskah.extensions' => 'Naskah harus berupa PDF, DOC, atau DOCX.',
            'naskah.max' => 'Ukuran naskah maksimal 10 MB.',
            'foto.max' => 'Ukuran foto maksimal 4 MB.',
            'setuju.accepted' => 'Centang pernyataan ini untuk mengirim.',
        ];
    }
}
