<?php

namespace App\Contracts;

/**
 * Defines the permissions and default role access provided by a module.
 */
interface ModulePermissions
{
    /**
     * Returns the permission names supported by the module.
     *
     * @return array<int, string> The module's permission names.
     */
    public static function all(): array;

    /**
     * Returns the default permission values keyed by role ID or title.
     *
     * @return array<int|string, array<string, bool>> Default permissions by role.
     */
    public static function defaults(): array;
}