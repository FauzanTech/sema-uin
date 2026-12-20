<?php

namespace App\Policies;

use App\Enums\Role;
use App\Policies\Concerns\BerbasisRole;

class PesanKontakPolicy extends BerbasisRole
{
    protected array $kelola = [Role::Pimpinan, Role::Humas];

    protected array $lihat = [];
}
