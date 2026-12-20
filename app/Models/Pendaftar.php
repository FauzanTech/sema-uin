<?php

namespace App\Models;

use App\Enums\StatusPendaftar;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pendaftar extends Model
{
    use HasFactory;

    protected $table = 'pendaftar';

    protected $fillable = [
        'rekrutmen_id', 'kode', 'nama', 'nim', 'email', 'no_hp', 'fakultas_id', 'prodi', 'angkatan',
        'pilihan_komisi_1_id', 'pilihan_komisi_2_id', 'motivasi', 'pengalaman', 'cv_path', 'status', 'catatan_panitia',
    ];

    protected $hidden = ['nim', 'email', 'no_hp', 'cv_path', 'catatan_panitia'];

    protected function casts(): array
    {
        return [
            'status' => StatusPendaftar::class,
            'angkatan' => 'integer',
        ];
    }

    public function rekrutmen(): BelongsTo
    {
        return $this->belongsTo(Rekrutmen::class);
    }

    public function fakultas(): BelongsTo
    {
        return $this->belongsTo(Fakultas::class);
    }

    public function pilihan1(): BelongsTo
    {
        return $this->belongsTo(Komisi::class, 'pilihan_komisi_1_id');
    }

    public function pilihan2(): BelongsTo
    {
        return $this->belongsTo(Komisi::class, 'pilihan_komisi_2_id');
    }
}
