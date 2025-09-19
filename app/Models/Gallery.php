<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

/**
 * App\Models\Gallery
 *
 * @property int $id
 * @property string $title
 * @property string $slug
 * @property string|null $description
 * @property string $image_url
 * @property int $user_id
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property Carbon|null $deleted_at
 * @property-read \App\Models\User $user
 */
class Gallery extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'image_url',
        'user_id',
    ];

    protected $casts = [
        'id'          => 'integer',
        'user_id'     => 'integer',
        'title'       => 'string',
        'slug'        => 'string',
        'description' => 'string',
        'image_url'   => 'string',
        'created_at'  => 'datetime',
        'updated_at'  => 'datetime',
        'deleted_at'  => 'datetime',
    ];

    public $timestamps = true;

    protected static function booted()
    {
        static::creating(function ($gallery) {
            $gallery->created_at = Carbon::now('UTC');
            $gallery->updated_at = Carbon::now('UTC');
        });

        static::updating(function ($gallery) {
            $gallery->updated_at = Carbon::now('UTC');
        });

        static::restoring(function ($gallery) {
            $gallery->created_at = Carbon::now('UTC');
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
