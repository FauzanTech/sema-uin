<?php

namespace App\Services;

/**
 * HMAC-SHA256 dari IP dengan app key. Dipakai HANYA sebagai kunci rate
 * limiter di cache (kedaluwarsa sendiri). IP mentah maupun hash-nya tidak
 * pernah ditulis ke tabel mana pun.
 */
class AnonymityHasher
{
    public function hash(?string $nilai, string $konteks = 'ip'): string
    {
        return hash_hmac('sha256', $konteks.'|'.($nilai ?? 'tanpa-ip'), (string) config('app.key'));
    }

    public function perangkat(): string
    {
        return $this->hash(request()->ip());
    }
}
