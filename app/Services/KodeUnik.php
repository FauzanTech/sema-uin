<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class KodeUnik
{
    /** Slug unik untuk sebuah model (menambah -2, -3, ... bila sudah dipakai). */
    public static function slug(string $model, string $teks, ?int $kecualiId = null, string $kolom = 'slug'): string
    {
        $dasar = Str::limit(Str::slug($teks), 80, '') ?: Str::lower(Str::random(8));
        $slug = $dasar;
        $n = 2;

        /** @var class-string<Model> $model */
        while ($model::query()
            ->when(method_exists($model, 'bootSoftDeletes'), fn ($q) => $q->withTrashed())
            ->where($kolom, $slug)
            ->when($kecualiId, fn ($q) => $q->whereKeyNot($kecualiId))
            ->exists()) {
            $slug = $dasar.'-'.$n++;
        }

        return $slug;
    }
}
