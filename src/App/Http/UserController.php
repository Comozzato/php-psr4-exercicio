<?php

declare(strict_types=1);

namespace App\Http;

use App\Enums\Roles;
use App\Services\UserServices;

class UserController
{
    public function __construct(private UserServices $userServices) {}

    public function registerUser(string $name, string $email, string $role, string $password): array
    {
        $role = Roles::from($role);
        echo 'Registering user with role: ' . $role->value . PHP_EOL;
        if (!$role) {
            echo 'Invalid role provided.';
            return ['status' => 'Invalid role'];
        }

        $this->userServices->createUser($name, $email, $role, $password);
        echo 'User registered successfully.';
        return ['status' => 'User registered successfully'];
    }
}
