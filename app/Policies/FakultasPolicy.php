<?php

namespace App\Policies;

use App\Enums\Role;
use App\Policies\Concerns\BerbasisRole;

class FakultasPolicy extends BerbasisRole
{
    protected array $kelola = [];

    protected array $lihat = [Role::Pimpinan];
}
