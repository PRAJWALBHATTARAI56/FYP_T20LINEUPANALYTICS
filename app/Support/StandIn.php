<?php

namespace App\Support;

class StandIn
{
    public static function forRole(string $role, array $bench): ?string
    {
        $name = $bench[$role] ?? null;
        if (! is_string($name) || $name === '') {
            return null;
        }

        return $name;
    }
}
