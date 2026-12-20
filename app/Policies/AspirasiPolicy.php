<?php

namespace App\Policies;

use App\Enums\Role;
use App\Models\Aspirasi;
use App\Models\User;

/**
 * Pimpinan: semua aspirasi. Admin Komisi: HANYA aspirasi komisinya.
 * Aspirasi tidak dibuat dari admin (hanya lewat Kotak Aspirasi publik).
 * Hapus (soft delete) hanya Super Admin (Gate::before).
 */
class AspirasiPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole([Role::Pimpinan->value, Role::AdminKomisi->value]);
    }

    public function view(User $user, Aspirasi $aspirasi): bool
    {
        return $this->bolehAkses($user, $aspirasi);
    }

    public function update(User $user, Aspirasi $aspirasi): bool
    {
        return $this->bolehAkses($user, $aspirasi);
    }

    /** Memindahkan aspirasi ke komisi lain hanya pimpinan. */
    public function pindahKomisi(User $user, Aspirasi $aspirasi): bool
    {
        return $user->hasRole(Role::Pimpinan->value);
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function delete(User $user, Aspirasi $aspirasi): bool
    {
        return false;
    }

    public function deleteAny(User $user): bool
    {
        return false;
    }

    public function restore(User $user, Aspirasi $aspirasi): bool
    {
        return false;
    }

    public function forceDelete(User $user, Aspirasi $aspirasi): bool
    {
        return false;
    }

    private function bolehAkses(User $user, Aspirasi $aspirasi): bool
    {
        if ($user->hasRole(Role::Pimpinan->value)) {
            return true;
        }

        return $user->hasRole(Role::AdminKomisi->value)
            && $user->komisi_id !== null
            && $aspirasi->komisi_id === $user->komisi_id;
    }
}
