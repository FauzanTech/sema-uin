<?php

namespace App\Models;

use App\Observers\BersihkanCachePublik;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[ObservedBy(BersihkanCachePublik::class)]
class Notulensi extends Model
{
    use HasFactory;

    protected $table = 'notulensi';

    protected $fillable = [
        'sidang_id', 'isi', 'ringkasan_keputusan', 'hadir', 'total_anggota',
        'file_path', 'disahkan_at', 'published_at',
    ];

    protected function casts(): array
    {
        return [
            'hadir' => 'integer',
            'total_anggota' => 'integer',
            'disahkan_at' => 'datetime',
            'published_at' => 'datetime',
        ];
    }

    public function sidang(): BelongsTo
    {
        return $this->belongsTo(Sidang::class);
    }

    public function scopeTerbit(Builder $query): void
    {
        $query->whereNotNull('published_at')->where('published_at', '<=', now());
    }

    /** @return list<string> satu keputusan per baris */
    public function daftarKeputusan(): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R/', (string) $this->ringkasan_keputusan))));
    }

    public function persenKehadiran(): ?int
    {
        return $this->total_anggota ? (int) round($this->hadir / $this->total_anggota * 100) : null;
    }
}
