<?php

namespace App\Contracts;

/**
 * Defines the contract for retrieving role permissions for a module.
 */
interface ModulePermissionStorage
{
    /**
     * Determines whether the specified role has a module permission.
     *
     * @param  string  $module  The module identifier.
     * @param  int  $roleId  The role identifier.
     * @param  string  $permission  The permission to check.
     * @return bool True if the permission is enabled; otherwise, false.
     */
    public function allows(string $module, int $roleId, string $permission): bool;
}
