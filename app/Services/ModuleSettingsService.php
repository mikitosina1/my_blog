<?php

namespace App\Services;

use App\Models\ModuleSettings;

/**
 * Reads, updates, and deletes module settings.
 */
class ModuleSettingsService
{
    /**
     * Saves new settings for a module and returns the refreshed model.
     *
     * @param  string  $moduleId  The module identifier.
     * @param  array<string, mixed>  $settings  The new module settings.
     * @return ModuleSettings The refreshed settings model.
     */
    public function update(
        string $moduleId,
        array $settings
    ): ModuleSettings {
        $moduleSettings = $this->get($moduleId);

        $moduleSettings->update(['settings' => $settings]);

        return $moduleSettings->refresh();
    }

    /**
     * Finds the module settings or creates a record with empty settings.
     *
     * @param  string  $moduleId  The module identifier.
     * @return ModuleSettings The existing or newly created settings model.
     */
    public function get(
        string $moduleId
    ): ModuleSettings {
        return ModuleSettings::firstOrCreate(['module_id' => $moduleId], ['settings' => []]);
    }

    /**
     * Deletes the settings record for the specified module, if one exists.
     *
     * @param  string  $moduleId  The module identifier.
     * @return void
     */
    public function delete(
        string $moduleId
    ): void {
        ModuleSettings::where('module_id', $moduleId)->delete();
    }
}
