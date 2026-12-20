<?php

namespace App\Policies\Concerns;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

/**
 * Policy sederhana berbasis role. Super Admin selalu lolos lewat Gate::before
 * (AppServiceProvider). Subclass cukup mengisi $kelola dan $lihat.
 *
 * @property list<Role> $kelola role yang boleh membuat/mengubah/menghapus
 * @property list<Role> $lihat role yang hanya boleh melihat
 */
abstract class BerbasisRole
{
    /** @var list<Role> */
    protected array $kelola = [];

    /** @var list<Role> */
    protected array $lihat = [];

    protected function punya(User $user, array $roles): bool
    {
        return $roles !== [] && $user->hasAnyRole(array_map(fn (Role $r) => $r->value, $roles));
    }

    public function viewAny(User $user): bool
    {
        return $this->punya($user, [...$this->kelola, ...$this->lihat]);
    }

    public function view(User $user, Model $model): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $this->punya($user, $this->kelola);
    }

    public function update(User $user, Model $model): bool
    {
        return $this->punya($user, $this->kelola);
    }

    public function delete(User $user, Model $model): bool
    {
        return $this->punya($user, $this->kelola);
    }

    public function deleteAny(User $user): bool
    {
        return $this->punya($user, $this->kelola);
    }

    public function restore(User $user, Model $model): bool
    {
        return $this->punya($user, $this->kelola);
    }

    public function restoreAny(User $user): bool
    {
        return $this->punya($user, $this->kelola);
    }

    /** Hapus permanen hanya Super Admin (lewat Gate::before). */
    public function forceDelete(User $user, Model $model): bool
    {
        return false;
    }

    public function forceDeleteAny(User $user): bool
    {
        return false;
    }

    public function reorder(User $user): bool
    {
        return $this->punya($user, $this->kelola);
    }
}
