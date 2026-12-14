<?php

namespace App\Services;

use App\Models\ModuleSettings;
use App\Models\Role;
use Illuminate\Support\Facades\Schema;

/**
 * Initializes module permission settings using the module's defaults.
 */
final readonly class ModuleSettingsInitializer
{
    /**
     * Creates the initializer with module permission and settings services.
     *
     * @param  ModulePermissionService  $permissions  Service for retrieving permissions and their defaults.
     * @param  ModuleSettingsService  $settings  Service for reading and saving settings.
     */
    public function __construct(
        private ModulePermissionService $permissions,
        private ModuleSettingsService $settings
    ) {}

    /**
     * Creates or updates module settings, adding any missing default permissions.
     *
     * @param  string  $moduleName  The module name used to retrieve its permissions.
     * @param  string  $moduleId  The module identifier in the settings store.
     * @return ModuleSettings|null The settings model, or null if the required tables do not exist yet.
     */
    public function initialize(
        string $moduleName,
        string $moduleId
    ): ?ModuleSettings {
        if (! Schema::hasTable('roles') || ! Schema::hasTable('module_settings')) {
            return null;
        }

        $availablePermissions = $this->permissions->get($moduleName);

        if ($availablePermissions === []) {
            return $this->settings->get($moduleId);
        }

        $defaults = $this->normalizeDefaults($this->permissions->getDefaults($moduleName), $availablePermissions);

        $moduleSettings = $this->settings->get($moduleId);
        $current = $moduleSettings->getSettings();

        $mergedPermissions = $this->mergePermissions($current['permissions'] ?? [], $defaults, $availablePermissions);

        if (($current['permissions'] ?? []) === $mergedPermissions) {
            return $moduleSettings;
        }

        $current['permissions'] = $mergedPermissions;

        $moduleSettings->update(['settings' => $current]);

        return $moduleSettings->refresh();
    }

    /**
     * Normalizes defaults into a structure keyed by role IDs.
     *
     * @param  array<int|string, array<string, bool>>  $defaults  Defaults keyed by role ID or role title.
     * @param  array<string>  $availablePermissions  Permissions declared by the module.
     * @return array<string, array<string, bool>> Default permissions grouped by role ID.
     */
    private function normalizeDefaults(
        array $defaults,
        array $availablePermissions
    ): array {
        $roleIdsByTitle = Role::query()->pluck('id', 'title')->mapWithKeys(fn (
            $id,
            string $title
        ) => [$title => (string) $id])->all();

        $normalized = [];

        foreach ($defaults as $role => $rolePermissions) {
            $roleId = is_numeric($role) ? (string) $role : ($roleIdsByTitle[$role] ?? null);

            if ($roleId === null || $roleId === '0') {
                continue;
            }

            foreach ($availablePermissions as $permission) {
                $normalized[$roleId][$permission] = (bool) ($rolePermissions[$permission] ?? false);
            }
        }

        return $normalized;
    }

    /**
     * Adds missing permissions without overwriting values that are already saved.
     *
     * @param  array<string, array<string, bool>>  $current  Existing role permissions.
     * @param  array<string, array<string, bool>>  $defaults  Default permissions for roles.
     * @param  array<string>  $availablePermissions  Permissions declared by the module.
     * @return array<string, array<string, bool>> The merged role permissions.
     */
    private function mergePermissions(
        array $current,
        array $defaults,
        array $availablePermissions
    ): array {
        foreach ($defaults as $roleId => $rolePermissions) {
            foreach ($availablePermissions as $permission) {
                if (! \array_key_exists($permission, $current[$roleId] ?? [])) {
                    $current[$roleId][$permission] = $rolePermissions[$permission] ?? false;
                }
            }
        }

        return $current;
    }
}
