<?php

namespace App\Enums\Concerns;

/**
 * Menerjemahkan varian warna desain (ok/warn/bad/info/mute) ke nama warna
 * Filament, supaya badge di admin konsisten dengan situs publik.
 */
trait HasBadgeColor
{
    public function getColor(): string|array|null
    {
        return match ($this->color()) {
            'ok' => 'success',
            'warn', 'gold' => 'warning',
            'bad' => 'danger',
            'info' => 'info',
            default => 'gray',
        };
    }
}
