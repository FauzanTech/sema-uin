<?php

namespace App\Policies;

use App\Enums\Role;
use App\Policies\Concerns\BerbasisRole;

class RekrutmenPolicy extends BerbasisRole
{
    protected array $kelola = [Role::Pimpinan, Role::Sekretaris];

    protected array $lihat = [];
}
