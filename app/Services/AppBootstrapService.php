<?php

namespace App\Services;

use Illuminate\Contracts\Filesystem\FileNotFoundException;
use Illuminate\Support\Facades\File;
use JsonException;

use function is_array;

/**
 * Prepares application data and module translations for the client.
 */
class AppBootstrapService
{
    /**
     * Collects the locale, enabled modules, and available translations.
     *
     * @return array<string, mixed> Bootstrap data for the client.
     *
     * @throws FileNotFoundException
     * @throws JsonException
     */
    public function get(): array
    {
        return [
            'locale' => app()->getLocale(),
            'enabledModules' => $this->getEnabledModuleAliases(),

            'translations' => ['core' => $this->getCoreTranslations()],

            'modules' => $this->getModuleTranslations(),
        ];
    }

    /**
     * Returns the aliases of enabled modules that define an alias.
     *
     * @return array<int, string> The aliases of enabled modules.
     *
     * @throws FileNotFoundException If the module status file cannot be read.
     * @throws JsonException If the module status file contains invalid JSON.
     */
    private function getEnabledModuleAliases(): array
    {
        $aliases = [];

        foreach ($this->getEnabledModules() as $moduleName) {
            $module = $this->getModuleDefinition($moduleName);
            if (isset($module['alias']) && \is_string($module['alias'])) {
                $aliases[] = $module['alias'];
            }
        }

        return $aliases;
    }

    /**
     * Reads the names of enabled modules from the application status file.
     *
     * @return array<int, string> Enabled module names, or an empty list if the file is absent.
     *
     * @throws FileNotFoundException
     * @throws JsonException
     */
    private function getEnabledModules(): array
    {
        $path = base_path('modules_statuses.json');

        if (! File::exists($path)) {
            return [];
        }

        $statuses = json_decode(File::get($path), true, flags: JSON_THROW_ON_ERROR);

        return array_keys(array_filter($statuses, static fn (bool $enabled): bool => $enabled));
    }

    /**
     * Loads the JSON definition for the specified module.
     *
     * @param  string  $moduleName  The module name used to build the file path.
     * @return array<string, mixed>|null The decoded definition, or null if the file is absent or not an array.
     *
     * @throws FileNotFoundException
     * @throws JsonException
     */
    private function getModuleDefinition(string $moduleName): ?array
    {
        $path = module_path($moduleName, 'module.json');

        if (! File::exists($path)) {
            return null;
        }

        $module = json_decode(File::get($path), true, flags: JSON_THROW_ON_ERROR);

        return is_array($module) ? $module : null;
    }

    /**
     * Loads translations for the application's core sections in the current locale.
     *
     * @return array<string, mixed> Core translations keyed by section name.
     */
    private function getCoreTranslations(): array
    {
        return [
            'aside' => trans('aside'),
            'home' => trans('home'),
            'about' => trans('about'),
            'basic' => trans('basic'),
            'user_cloud' => trans('user_cloud'),
            'auth' => trans('auth'),
            'legal' => trans('legal'),
            'register' => trans('register'),
            'errors' => trans('errors'),
        ];
    }

    /**
     * Loads translations for enabled modules that have translation files.
     *
     * @return array<string, array<string, mixed>> Translations grouped by module alias.
     *
     * @throws FileNotFoundException
     * @throws JsonException
     */
    private function getModuleTranslations(): array
    {
        $translations = [];

        foreach ($this->getEnabledModules() as $moduleName) {
            $module = $this->getModuleDefinition($moduleName);

            if ($module === null) {
                continue;
            }

            $moduleTranslations = $this->loadModuleTranslations($moduleName);

            if ($moduleTranslations === []) {
                continue;
            }

            $translations[$module['alias']] = $moduleTranslations;
        }

        return $translations;
    }

    /**
     * Loads and merges a module's PHP translation files for the current locale.
     *
     * @param  string  $moduleName  The module whose translation directory is loaded.
     * @return array<string, mixed> The merged translations, or an empty array if the directory is absent.
     */
    private function loadModuleTranslations(string $moduleName): array
    {
        $locale = app()->getLocale();

        $path = module_path($moduleName, "resources/lang/{$locale}");

        if (! File::isDirectory($path)) {
            return [];
        }

        $translationFiles = [];

        foreach (File::files($path) as $file) {
            if ($file->getExtension() !== 'php') {
                continue;
            }

            $data = require $file->getRealPath();

            if (! is_array($data)) {
                continue;
            }

            $translationFiles[] = $data;
        }

        return array_replace_recursive([], ...$translationFiles);
    }
}
