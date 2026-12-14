<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Represents an article stored in the articles table.
 *
 * @property int $id The article identifier.
 * @property string $role The article title.
 * @property string $tags The article tags.
 * @property string $text The article body or description.
 * @property string $user_id The identifier of the article creator.
 * @property string $created_at The creation timestamp.
 * @property string $updated_at The last update timestamp.
 */
class Article extends Model
{
    use HasFactory;
}
