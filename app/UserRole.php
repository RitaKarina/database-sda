<?php

namespace App;

enum UserRole: string
{
    case Admin = 'admin';
    case Operator = 'operator';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Admin',
            self::Operator => 'Operator',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Admin => 'text-bg-warning text-dark',
            self::Operator => 'text-bg-light text-dark',
        };
    }
}
