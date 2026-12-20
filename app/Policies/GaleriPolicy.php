<?php

namespace App\Policies;

use App\Enums\Role;
use App\Policies\Concerns\BerbasisRole;

class GaleriPolicy extends BerbasisRole
{
    protected array $kelola = [Role::Humas];

    protected array $lihat = [Role::Pimpinan];
}
