<?php

declare(strict_types=1);

namespace App\Services;

use App\Model\User;

interface UserRepositoryInterface
{
    public function saveUser(User $user): bool;
}
