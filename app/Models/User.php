<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Laravel\Sanctum\HasApiTokens;

/**
 * Represents an application user and provides authentication-related behavior.
 *
 * @property int $id The user identifier.
 * @property string $name The user's first name.
 * @property string $lastname The user's last name.
 * @property string|null $date_of_birth The user's date of birth.
 * @property string $email The user's email address.
 * @property string|null $email_verified_at The email verification timestamp.
 * @property string $password The user's hashed password.
 * @property string|null $remember_token The token used to remember the user (hidden).
 * @property string $profile_photo The user's profile photo filename.
 * @property string $bio A short user biography.
 * @property int $role_id The user's role identifier.
 * @property string $ip_address The user's most recently recorded IP address.
 * @property int $visitor Whether the user is marked as a visitor (hidden).
 */
class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'users';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'lastname',
        'date_of_birth',
        'email',
        'email_verified_at',
        'password',
        'profile_photo',
        'bio',
        'role_id',
        'ip_address',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = ['password', 'remember_token', 'visitor'];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = ['email_verified_at' => 'datetime', 'date_of_birth' => 'date:Y-m-d', 'password' => 'hashed'];

    protected $guarded = ['*', '\\', 'drop', '/', 'table'];

    /**
     * Defines the relationship to the user's role.
     *
     * @return BelongsTo The role assigned to this user.
     */
    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'role_id', 'id');
    }

    /**
     * Determines whether the user's role is the administrator role.
     *
     * @return bool True if the user is an administrator; otherwise, false.
     */
    public function isAdmin(): bool
    {
        return $this->role->title === Role::ADMIN;
    }

    /**
     * Returns the public URL of the profile photo or the default image.
     *
     * @return string The public profile photo URL.
     */
    public function profilePhotoUrl(): string
    {
        return $this->profile_photo && $this->profile_photo !== 'defUser.jpg' ? Storage::disk('public')->url(
            'profile_photos/'.$this->profile_photo
        ) : URL::to('images/defUser.jpg');
    }
}
