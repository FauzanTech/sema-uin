<?php

namespace App\Policies;

use App\Enums\Role;
use App\Policies\Concerns\BerbasisRole;

class RegulasiVersiPolicy extends BerbasisRole
{
    protected array $kelola = [Role::Sekretaris];

    protected array $lihat = [Role::Pimpinan, Role::AdminKomisi];
}
