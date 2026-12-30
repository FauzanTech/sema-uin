<?php

namespace App\Models;

use App\Enums\JenisRegulasi;
use App\Enums\StatusRegulasi;
use App\Models\Concerns\SlugOtomatis;
use App\Observers\BersihkanCachePublik;
use Database\Factories\RegulasiFactory;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

#[ObservedBy(BersihkanCachePublik::class)]
class Regulasi extends Model
{
    /** @use HasFactory<RegulasiFactory> */
    use HasFactory, LogsActivity, SlugOtomatis, SoftDeletes;

    protected $table = 'regulasi';

    protected $fillable = [
        'jenis', 'nomor', 'penerbit', 'tahun', 'judul', 'slug', 'ringkasan', 'status',
        'tanggal_ditetapkan', 'komisi_id', 'sidang_id', 'published_at', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'jenis' => JenisRegulasi::class,
            'status' => StatusRegulasi::class,
            'tanggal_ditetapkan' => 'date',
            'published_at' => 'datetime',
            'tahun' => 'integer',
            'jumlah_unduh' => 'integer',
        ];
    }

    public function komisi(): BelongsTo
    {
        return $this->belongsTo(Komisi::class);
    }

    public function sidang(): BelongsTo
    {
        return $this->belongsTo(Sidang::class);
    }

    public function pembuat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function versi(): HasMany
    {
        return $this->hasMany(RegulasiVersi::class)->orderByDesc('nomor_versi');
    }

    public function versiTerkini(): HasOne
    {
        return $this->hasOne(RegulasiVersi::class)->where('is_terkini', true);
    }

    /** Regulasi lain yang diubah/dicabut/dirujuk oleh regulasi ini. */
    public function terkait(): BelongsToMany
    {
        return $this->belongsToMany(Regulasi::class, 'regulasi_relasi', 'regulasi_id', 'terkait_id')
            ->withPivot('jenis')->withTimestamps();
    }

    /** Regulasi yang mengubah/mencabut regulasi ini. */
    public function dirujukOleh(): BelongsToMany
    {
        return $this->belongsToMany(Regulasi::class, 'regulasi_relasi', 'terkait_id', 'regulasi_id')
            ->withPivot('jenis')->withTimestamps();
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('regulasi')
            ->logOnly(['jenis', 'nomor', 'judul', 'status', 'tanggal_ditetapkan', 'published_at', 'komisi_id', 'sidang_id'])
            ->logOnlyDirty()
            ->dontLogEmptyChanges();
    }

    /** Hanya yang sudah dipublikasikan dan bukan draf internal. */
    public function scopePublik(Builder $query): void
    {
        $query->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->where('status', '!=', StatusRegulasi::Draf);
    }

    /**
     * Pencarian judul & ringkasan. FULLTEXT di MySQL/MariaDB, LIKE di SQLite (test).
     */
    public function scopeCari(Builder $query, ?string $kata): void
    {
        $kata = trim((string) $kata);

        if ($kata === '') {
            return;
        }

        if ($query->getConnection()->getDriverName() === 'sqlite') {
            $query->where(fn (Builder $q) => $q
                ->where('judul', 'like', "%{$kata}%")
                ->orWhere('ringkasan', 'like', "%{$kata}%"));

            return;
        }

        $query->whereFullText(['judul', 'ringkasan'], $kata);
    }
}
