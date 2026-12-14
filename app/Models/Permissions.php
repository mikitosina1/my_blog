<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * Represents a permission that can be assigned to roles.
 */
class Permissions extends Model
{
    /** @var string The database table used by this model. */
    protected $table = 'permissions';

    /**
     * Defines the many-to-many relationship between this permission and roles.
     *
     * @return BelongsToMany The roles associated with this permission.
     */
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'roles');
    }
}
