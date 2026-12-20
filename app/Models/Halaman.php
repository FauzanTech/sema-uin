<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

/**
 * Halaman statis. Kolom "blok" berisi konten terstruktur (visi, misi,
 * fungsi, filosofi logo, dst.) yang diedit lewat Repeater di admin.
 */
class Halaman extends Model
{
    protected $table = 'halaman';

    protected $fillable = ['judul', 'slug', 'ringkasan', 'isi', 'blok'];

    protected function casts(): array
    {
        return ['blok' => 'array'];
    }

    protected static function booted(): void
    {
        static::saved(fn (Halaman $h) => Cache::forget("halaman.{$h->slug}"));
        static::deleted(fn (Halaman $h) => Cache::forget("halaman.{$h->slug}"));
    }

    public static function ambil(string $slug): ?self
    {
        return Cache::remember("halaman.{$slug}", 3600, fn () => static::query()->where('slug', $slug)->first());
    }

    public function blok(string $kunci, mixed $default = null): mixed
    {
        return data_get($this->blok, $kunci, $default);
    }
}
