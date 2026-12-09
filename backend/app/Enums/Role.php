<?php

namespace App\Enums;

enum Role: string
{
    case Admin = 'admin';
    case Developer = 'developer';
    case Operator = 'operator';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Admin Diskominfo',
            self::Developer => 'Developer',
            self::Operator => 'Operator Perangkat Daerah',
        };
    }
}
