<?php

namespace App\Policies;

use App\Enums\Role;
use App\Policies\Concerns\BerbasisRole;

class PengawasanProkerPolicy extends BerbasisRole
{
    protected array $kelola = [Role::Pimpinan, Role::AdminKomisi];

    protected array $lihat = [];
}
