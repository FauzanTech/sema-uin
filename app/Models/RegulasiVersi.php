<?php

namespace App\Models;

use App\Observers\BersihkanCachePublik;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

#[ObservedBy(BersihkanCachePublik::class)]
class RegulasiVersi extends Model
{
    use HasFactory, LogsActivity;

    protected $table = 'regulasi_versi';

    protected $fillable = [
        'regulasi_id', 'nomor_versi', 'file_path', 'file_size', 'file_sha256',
        'jumlah_halaman', 'catatan_perubahan', 'is_terkini', 'uploaded_by',
    ];

    protected function casts(): array
    {
        return [
            'is_terkini' => 'boolean',
            'file_size' => 'integer',
            'nomor_versi' => 'integer',
        ];
    }

    public function regulasi(): BelongsTo
    {
        return $this->belongsTo(Regulasi::class);
    }

    public function pengunggah(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function ukuranTerbaca(): string
    {
        $kb = $this->file_size / 1024;

        return $kb >= 1024 ? number_format($kb / 1024, 1, ',', '.').' MB' : number_format(max($kb, 1), 0, ',', '.').' KB';
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('regulasi')
            ->logOnly(['regulasi_id', 'nomor_versi', 'file_sha256', 'is_terkini', 'catatan_perubahan'])
            ->logOnlyDirty()
            ->dontLogEmptyChanges();
    }
}
