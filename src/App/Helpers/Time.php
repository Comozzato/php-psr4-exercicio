<?php

declare(strict_types=1);

namespace App\Helpers;

trait Time
{
    public function getCurrentTimestamp(): string
    {
        return date("Y-m-d H:i:s");
    }
}
