<?php

namespace App\Models;

use App\Enums\StatusAspirasi;
use App\Observers\BersihkanCachePublik;
use Database\Factories\AspirasiFactory;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

/**
 * Anonimitas: model ini tidak punya kolom IP/hash IP. Identitas pengirim
 * (nama/email/NIM) WAJIB null bila is_anonim = true — dipaksa di sini
 * (saving) dan di Action KirimAspirasi (Tahap 4b).
 */
#[ObservedBy(BersihkanCachePublik::class)]
class Aspirasi extends Model
{
    /** @use HasFactory<AspirasiFactory> */
    use HasFactory, LogsActivity, SoftDeletes;

    protected $table = 'aspirasi';

    protected $fillable = [
        'kode_tiket', 'public_id', 'kategori_id', 'fakultas_id', 'komisi_id', 'judul', 'isi',
        'is_anonim', 'nama_pengirim', 'email_pengirim', 'nim_pengirim',
        'no_hp_pengirim', 'angkatan_pengirim', 'status',
        'is_publik', 'ringkasan_publik', 'status_changed_at',
    ];

    /** Jangan pernah ikut ter-serialisasi ke JSON/Livewire secara tidak sengaja. */
    protected $hidden = [
        'kode_tiket', 'isi', 'nama_pengirim', 'email_pengirim', 'nim_pengirim',
        'no_hp_pengirim', 'angkatan_pengirim',
    ];

    protected function casts(): array
    {
        return [
            'status' => StatusAspirasi::class,
            'is_anonim' => 'boolean',
            'is_publik' => 'boolean',
            'status_changed_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Aspirasi $aspirasi) {
            if ($aspirasi->is_anonim) {
                $aspirasi->nama_pengirim = null;
                $aspirasi->email_pengirim = null;
                $aspirasi->nim_pengirim = null;
                $aspirasi->no_hp_pengirim = null;
                $aspirasi->angkatan_pengirim = null;
            }
        });
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriAspirasi::class, 'kategori_id');
    }

    public function fakultas(): BelongsTo
    {
        return $this->belongsTo(Fakultas::class);
    }

    public function komisi(): BelongsTo
    {
        return $this->belongsTo(Komisi::class);
    }

    public function lampiran(): HasMany
    {
        return $this->hasMany(AspirasiLampiran::class);
    }

    public function tanggapan(): HasMany
    {
        return $this->hasMany(AspirasiTanggapan::class)->latest();
    }

    public function tanggapanPublik(): HasMany
    {
        return $this->hasMany(AspirasiTanggapan::class)->publik()->oldest();
    }

    /**
     * Audit log hanya mencatat kolom alur kerja. Identitas pengirim dan isi
     * aspirasi tidak pernah masuk activity_log.
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('aspirasi')
            ->logOnly(['status', 'komisi_id', 'is_publik', 'ringkasan_publik'])
            ->logOnlyDirty()
            ->dontLogEmptyChanges();
    }

    public function riwayatStatus(): HasMany
    {
        return $this->hasMany(AspirasiRiwayatStatus::class)->orderBy('created_at');
    }

    /** Aspirasi yang boleh tampil di halaman publik. */
    public function scopePublik(Builder $query): void
    {
        $query->where('is_publik', true)
            ->whereNotNull('ringkasan_publik')
            ->whereIn('status', StatusAspirasi::sudahDitindaklanjuti());
    }
}
