<?php

namespace App\Services;

use App\Contracts\ModulePermissionStorage;

/**
 * Reads role permissions from module settings.
 */
final readonly class ModulePermissionStorageService implements ModulePermissionStorage
{
    /**
     * Creates the storage using the module settings service.
     *
     * @param  ModuleSettingsService  $settings  Service for retrieving module settings.
     */
    public function __construct(
        private ModuleSettingsService $settings
    ) {}

    /**
     * Checks whether a permission is enabled for the specified role in a module.
     *
     * @param  string  $module  The module identifier.
     * @param  int  $roleId  The user's role identifier.
     * @param  string  $permission  The permission name to check.
     * @return bool True if the permission is enabled; otherwise, false.
     */
    public function allows(
        string $module,
        int $roleId,
        string $permission
    ): bool {
        $settings = $this->settings->get($module)->getSettings();

        return (bool) ($settings['permissions'][(string) $roleId][$permission] ?? false);
    }
}
