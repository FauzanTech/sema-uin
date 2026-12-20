<?php

namespace App\Models;

use App\Enums\StatusProker;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PengawasanProker extends Model
{
    use HasFactory;

    protected $table = 'pengawasan_proker';

    protected $fillable = [
        'periode_id', 'laporan_kinerja_id', 'lembaga', 'bidang', 'nama_program', 'status', 'progres', 'catatan_publik',
    ];

    protected function casts(): array
    {
        return [
            'status' => StatusProker::class,
            'progres' => 'integer',
        ];
    }

    public function periode(): BelongsTo
    {
        return $this->belongsTo(Periode::class);
    }

    public function laporan(): BelongsTo
    {
        return $this->belongsTo(LaporanKinerja::class, 'laporan_kinerja_id');
    }
}
