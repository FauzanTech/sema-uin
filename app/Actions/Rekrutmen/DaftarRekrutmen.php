<?php

namespace App\Actions\Rekrutmen;

use App\Enums\StatusPendaftar;
use App\Models\Fakultas;
use App\Models\Pendaftar;
use App\Models\Rekrutmen;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class DaftarRekrutmen
{
    public function handle(Rekrutmen $rekrutmen, array $data, ?UploadedFile $cv = null): Pendaftar
    {
        if (! $rekrutmen->isBuka()) {
            throw ValidationException::withMessages(['form' => 'Pendaftaran sedang tidak dibuka.']);
        }

        if ($rekrutmen->pendaftar()->where('nim', $data['nim'])->exists()) {
            throw ValidationException::withMessages(['nim' => 'NIM ini sudah terdaftar pada rekrutmen ini.']);
        }

        $cvPath = $cv?->storeAs('cv', Str::ulid()->toBase32().'.pdf', 'dokumen');

        do {
            $kode = 'REK-'.Str::upper(Str::random(6));
        } while (Pendaftar::query()->where('kode', $kode)->exists());

        return Pendaftar::create([
            'rekrutmen_id' => $rekrutmen->id,
            'kode' => $kode,
            'nama' => Str::squish(strip_tags($data['nama'])),
            'nim' => trim($data['nim']),
            'email' => Str::lower(trim($data['email'])),
            'no_hp' => preg_replace('/[^0-9+]/', '', $data['no_hp']),
            'fakultas_id' => $data['fakultas_id'],
            'prodi' => Str::squish(strip_tags((string) ($data['prodi'] ?? '')))
                ?: Fakultas::query()->whereKey($data['fakultas_id'])->value('nama'),
            'angkatan' => (int) $data['angkatan'],
            'pilihan_komisi_1_id' => $data['pilihan_komisi_1_id'],
            'pilihan_komisi_2_id' => $data['pilihan_komisi_2_id'] ?: null,
            'motivasi' => trim(strip_tags($data['motivasi'])),
            'pengalaman' => trim(strip_tags((string) ($data['pengalaman'] ?? ''))) ?: null,
            'cv_path' => $cvPath,
            'status' => StatusPendaftar::Baru,
        ]);
    }
}
