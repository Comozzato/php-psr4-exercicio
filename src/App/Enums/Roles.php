<?php

declare(strict_types=1);

namespace App\Enums;

Enum Roles: string
{
    case ADMIN = 'admin';
    case USER = 'user';
    case GUEST = 'guest';
}


