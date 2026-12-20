<?php

namespace App\Policies;

use App\Enums\Role;
use App\Models\User;
use Spatie\Activitylog\Models\Activity;

/** Audit log hanya bisa dibaca; tidak ada yang boleh mengubah atau menghapus dari panel. */
class ActivityPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole(Role::Pimpinan->value);
    }

    public function view(User $user, Activity $activity): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, Activity $activity): bool
    {
        return false;
    }

    public function delete(User $user, Activity $activity): bool
    {
        return false;
    }

    public function deleteAny(User $user): bool
    {
        return false;
    }
}
