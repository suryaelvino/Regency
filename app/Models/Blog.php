<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

/**
 * App\Models\Blog
 *
 * @property int $id
 * @property string $title
 * @property string $slug
 * @property string $content
 * @property int $user_id
 * @property string|null $thumbnail_url
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property Carbon|null $deleted_at
 * @property-read \App\Models\User $user
 */
class Blog extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title',
        'slug',
        'content',
        'user_id',
        'thumbnail_url',
    ];

    protected $casts = [
        'user_id' => 'integer',
        'title' => 'string',
        'slug' => 'string',
        'content' => 'string',
        'thumbnail_url' => 'string',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public $timestamps = true;

    protected static function booted()
    {
        static::creating(function ($blog) {
            $blog->created_at = Carbon::now('UTC');
            $blog->updated_at = Carbon::now('UTC');
        });

        static::updating(function ($blog) {
            $blog->updated_at = Carbon::now('UTC');
        });

        static::restoring(function ($blog) {
            $blog->created_at = Carbon::now('UTC');
        });
    }

    public function getCreatedAtAttribute($date)
    {
        return Carbon::parse($date)->setTimezone('UTC');
    }

    public function getUpdatedAtAttribute($date)
    {
        return Carbon::parse($date)->setTimezone('UTC');
    }

    public function getDeletedAtAttribute($date)
    {
        return Carbon::parse($date)->setTimezone('UTC');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
