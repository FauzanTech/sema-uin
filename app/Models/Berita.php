<?php

namespace App\Models;

use App\Enums\KategoriBerita;
use App\Enums\StatusBerita;
use App\Models\Concerns\SlugOtomatis;
use App\Observers\BersihkanCachePublik;
use App\Observers\KonversiGambarWebp;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

#[ObservedBy([BersihkanCachePublik::class, KonversiGambarWebp::class])]
class Berita extends Model
{
    use HasFactory, SlugOtomatis, SoftDeletes;

    public const KOLOM_GAMBAR = ['cover_path' => 'berita'];

    protected $table = 'berita';

    protected $fillable = [
        'judul', 'slug', 'kategori', 'ringkasan', 'isi', 'cover_path', 'cover_alt',
        'status', 'published_at', 'author_id',
    ];

    protected function casts(): array
    {
        return [
            'kategori' => KategoriBerita::class,
            'status' => StatusBerita::class,
            'published_at' => 'datetime',
            'dibaca' => 'integer',
        ];
    }

    public function penulis(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function scopeTerbit(Builder $query): void
    {
        $query->where('status', StatusBerita::Terbit)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    public function scopeCari(Builder $query, ?string $kata): void
    {
        $kata = trim((string) $kata);

        if ($kata === '') {
            return;
        }

        if ($query->getConnection()->getDriverName() === 'sqlite' || mb_strlen($kata) < 3) {
            $query->where(fn (Builder $q) => $q
                ->where('judul', 'like', "%{$kata}%")
                ->orWhere('ringkasan', 'like', "%{$kata}%"));

            return;
        }

        $query->whereFullText(['judul', 'ringkasan'], $kata);
    }

    protected function coverUrl(): Attribute
    {
        return Attribute::get(fn () => $this->cover_path ? Storage::disk('public')->url($this->cover_path) : null);
    }

    /** Estimasi waktu baca (200 kata/menit). */
    public function menitBaca(): int
    {
        return max(1, (int) ceil(str_word_count(strip_tags((string) $this->isi)) / 200));
    }

    public function ringkasanAtauPotongan(int $panjang = 160): string
    {
        return $this->ringkasan ?: Str::limit(trim(strip_tags((string) $this->isi)), $panjang);
    }
}
