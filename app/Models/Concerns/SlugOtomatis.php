<?php

namespace App\Models\Concerns;

use App\Services\KodeUnik;

/**
 * Mengisi kolom slug otomatis dari judul/nama bila admin mengosongkannya.
 * Model boleh mendefinisikan const SUMBER_SLUG (default "judul").
 */
trait SlugOtomatis
{
    protected static function bootSlugOtomatis(): void
    {
        static::saving(function ($model) {
            if (blank($model->slug)) {
                $sumber = defined(static::class.'::SUMBER_SLUG') ? static::SUMBER_SLUG : 'judul';
                $model->slug = KodeUnik::slug(static::class, (string) $model->{$sumber}, $model->getKey());
            }
        });
    }
}
