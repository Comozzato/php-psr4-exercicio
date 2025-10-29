<?php

declare(strict_types=1);

namespace App\Model;

use App\Enums\Roles;
use App\Helpers\Time;
use Ramsey\Uuid\Uuid;

class User
{
    use Time;

    public readonly string $id;
    public string $name;
    public readonly string $password;
    public string $email;
    public Roles $role;
    public string $createdAt;
    public string $updatedAt;
    
    public function __construct(string $name, string $email, Roles $role, string $password)
    {
        $this->id = Uuid::uuid4()->toString();
        $this->name = $name;
        $this->password = password_hash($password, PASSWORD_DEFAULT);
        $this->email = $email;
        $this->role = $role;
        $this->createdAt = $this->getCurrentTimestamp();
        $this->updatedAt = $this->getCurrentTimestamp();
    }
}
