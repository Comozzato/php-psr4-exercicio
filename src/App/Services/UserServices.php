<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\Roles;
use App\Model\User;
use App\Services\UserRepositoryInterface;

class UserServices
{

    public function __construct(private UserRepositoryInterface $userRepository) {}
    public function createUser(string $name, string $email, Roles $role, string $password): void
    {
        $user = new User($name, $email, $role, $password);
        $this->userRepository->saveUser($user);
    }
}
