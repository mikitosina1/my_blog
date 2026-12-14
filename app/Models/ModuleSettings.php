<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Stores configuration data associated with an application module.
 *
 * @method static self firstOrCreate(array $attributes = [], array $values = [])
 * @method static self where($column, $operator = null, $value = null, $boolean = 'and')
 */
class ModuleSettings extends Model
{
    protected $fillable = ['module_id', 'settings'];

    /**
     * Returns the module settings after Eloquent applies the configured array cast.
     *
     * @return array<string, mixed> The module's settings.
     */
    public function getSettings(): array
    {
        return $this->settings;
    }

    /**
     * Defines casts applied to model attributes.
     *
     * @return array<string, string> Attribute names and their cast types.
     */
    protected function casts(): array
    {
        return ['settings' => 'array'];
    }
}
