<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Represents a user role and its associated permissions.
 *
 * @property int $id The role identifier.
 * @property string $title The role title.
 * @property string $created_at The creation timestamp.
 * @property string $updated_at The last update timestamp.
 *
 * @method static Role|null find(int $id, array $columns = ['*']) Find a role by its identifier.
 * @method static Role|null findOrFail(int $id, array $columns = ['*']) Find a role by ID or throw an exception.
 * @method static Role|null first(array $columns = ['*']) Retrieve the first role.
 * @method static Role|null firstWhere(string $column, string $operator = null, mixed $value = null, string $boolean = 'and') Find a role by a column value.
 * @method static Builder where(string $column, string $operator = null, mixed $value = null, string $boolean = 'and') Add a where condition to the role query.
 */
class Role extends Model
{
    use HasFactory;

    public const string ADMIN = 'admin';

    public const string USER = 'user';

    /** @var string The database table used by this model. */
    protected $table = 'roles';

    /** @var array<int, string> Attributes allowed for mass assignment. */
    protected $fillable = ['title',];

    /**
     * Defines the many-to-many relationship between this role and permissions.
     *
     * @return BelongsToMany The permissions assigned to this role.
     */
    public function permissions(): BelongsToMany
    {
        return $this->belongsToMany(Permissions::class, 'permissions');
    }

    /**
     * Defines the one-to-many relationship between this role and users.
     *
     * @return HasMany The users assigned to this role.
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'role_id', 'id');
    }

    /**
     * Looks up and returns the title of a role by its identifier.
     *
     * @param  int  $role_id  The role identifier.
     * @return string The role title.
     */
    public function getRoleTitle(int $role_id): string
    {
        return self::find($role_id)->title;
    }

    /**
     * Determines whether this role is the administrator role.
     *
     * @return bool True if this is the administrator role; otherwise, false.
     */
    public function isAdmin(): bool
    {
        return $this->title === self::ADMIN;
    }
}
