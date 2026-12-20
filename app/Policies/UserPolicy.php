<?php

namespace App\Policies;

use App\Policies\Concerns\BerbasisRole;

class UserPolicy extends BerbasisRole
{
    protected array $kelola = [];

    protected array $lihat = [];
}
