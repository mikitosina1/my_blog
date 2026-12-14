<?php

namespace App\Services;

use App\Contracts\ModuleAuthorization;
use App\Contracts\ModulePermissionStorage;
use App\Models\User;

/**
 * Checks whether a user is allowed to perform an action in a module.
 */
final readonly class ModuleAuthorizationService implements ModuleAuthorization
{
    /**
     * Creates the authorization service with a module permission storage.
     *
     * @param  ModulePermissionStorage  $storage  The source of configured module permissions.
     */
    public function __construct(
        private ModulePermissionStorage $storage
    ) {}

    /**
     * Checks a permission; administrators are allowed to perform every action.
     *
     * @param  User  $user  The user whose access is being checked.
     * @param  string  $module  The module identifier.
     * @param  string  $permission  The permission to check.
     * @return bool True if the user is allowed to perform the action.
     */
    public function allows(
        User $user,
        string $module,
        string $permission
    ): bool {
        if ($user->isAdmin()) {
            return true;
        }

        return $this->storage->allows($module, $user->role_id, $permission);
    }
}
