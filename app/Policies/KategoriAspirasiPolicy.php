<?php

namespace App\Policies;

use App\Enums\Role;
use App\Policies\Concerns\BerbasisRole;

class KategoriAspirasiPolicy extends BerbasisRole
{
    protected array $kelola = [Role::Pimpinan];

    protected array $lihat = [];
}
