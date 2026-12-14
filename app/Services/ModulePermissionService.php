<?php

namespace App\Services;

use App\Contracts\ModulePermissions;

/**
 * Resolves module permission classes and retrieves their permissions and defaults.
 */
final class ModulePermissionService
{
    /**
     * Returns the permissions declared by a module.
     *
     * @param  string  $moduleName  The module name.
     * @return array<int, string> The permissions, or an empty array if no permission class is found.
     */
    public function get(
        string $moduleName
    ): array {
        $class = $this->resolveClass($moduleName);

        if ($class === null) {
            return [];
        }

        return $class::all();
    }

    /**
     * Resolves and validates the module's permission class.
     *
     * @param  string  $moduleName  The module name used to build the class name.
     * @return class-string<ModulePermissions>|null The valid permission class name, or null.
     */
    private function resolveClass(
        string $moduleName
    ): ?string {
        $class = \sprintf('Modules\\%s\\App\\Permissions\\%sPermissions', $moduleName, $moduleName);

        if (! class_exists($class)) {
            return null;
        }

        if (! is_subclass_of($class, ModulePermissions::class)) {
            return null;
        }

        return $class;
    }

    /**
     * Returns the module's default permissions for roles.
     *
     * @param  string  $moduleName  The module name.
     * @return array<int|string, array<string, bool>> Default permissions, or an empty array if no
     *                                                permission class is found.
     */
    public function getDefaults(
        string $moduleName
    ): array {
        $class = $this->resolveClass($moduleName);

        if ($class === null) {
            return [];
        }

        return $class::defaults();
    }
}
