<?php

namespace App\Filament\Support;

use App\Enums\Role;
use App\Models\User;

class Akses
{
    public static function user(): ?User
    {
        /** @var User|null */
        return auth()->user();
    }

    /** Super Admin & Pimpinan melihat lintas komisi. */
    public static function lintasKomisi(): bool
    {
        return (bool) self::user()?->hasAnyRole([Role::SuperAdmin->value, Role::Pimpinan->value]);
    }
}
