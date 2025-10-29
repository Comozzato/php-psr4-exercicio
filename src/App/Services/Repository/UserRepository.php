<?php

declare(strict_types=1);

namespace App\Services\Repository;

use App\Model\User;
use App\Services\UserRepositoryInterface;

class UserRepository implements UserRepositoryInterface
{
    public function saveUser(User $user): bool
    {
        $UserCreated = [
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role->value,
            'password' => $user->password
        ];

        // Simulating saving user to a data source
        $conteudo = file_get_contents(STORAGE_PATH . '/users.json');
        $arrayUsers = json_decode($conteudo, true) ?? [];
        echo "Usuário salvo com sucesso: " . $user->name . PHP_EOL;
        $arrayUsers[] = $UserCreated;
        $novoJson = json_encode($arrayUsers, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        file_put_contents(STORAGE_PATH . '/users.json', $novoJson);
        return true;
    }
}
