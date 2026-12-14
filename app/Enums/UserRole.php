<?php

namespace App\Enums;

/**
 * Defines the roles supported by the application.
 */
enum UserRole: string
{
    case Admin = 'admin';
    case User = 'user';

    /**
     * Returns the configured numeric identifier for this role.
     *
     * @return int The role identifier from application configuration.
     */
    public function id(): int
    {
        return match ($this) {
            self::Admin => config('roles.admin'),
            self::User => config('roles.user'),
        };
    }
}
