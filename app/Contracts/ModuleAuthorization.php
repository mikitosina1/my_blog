<?php

namespace App\Contracts;

use App\Models\User;

/**
 * Defines the contract for checking user access to module permissions.
 */
interface ModuleAuthorization
{
    /**
     * Determines whether a user may perform an action in a module.
     *
     * @param  User  $user  The user whose access is being checked.
     * @param  string  $module  The module identifier.
     * @param  string  $permission  The permission to check.
     * @return bool True if the action is allowed; otherwise, false.
     */
    public function allows(User $user, string $module, string $permission): bool;
}
