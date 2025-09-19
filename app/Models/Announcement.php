<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

/**
 * App\Models\Announcement
 *
 * @property int $id
 * @property string $title
 * @property string|null $content
 * @property string|null $attachment_url
 * @property Carbon|null $published_at
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property Carbon|null $deleted_at
 */
class Announcement extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title',
        'content',
        'attachment_url',
        'published_at',
    ];

    protected $casts = [
        'id'             => 'integer',
        'title'          => 'string',
        'content'        => 'string',
        'attachment_url' => 'string',
        'published_at'   => 'datetime',
        'created_at'     => 'datetime',
        'updated_at'     => 'datetime',
        'deleted_at'     => 'datetime',
    ];

    public $timestamps = true;

    protected static function booted()
    {
        static::creating(function ($announcement) {
            $announcement->created_at = Carbon::now('UTC');
            $announcement->updated_at = Carbon::now('UTC');
        });

        static::updating(function ($announcement) {
            $announcement->updated_at = Carbon::now('UTC');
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

    public function getPublishedAtAttribute($date)
    {
        return $date ? Carbon::parse($date)->setTimezone('UTC') : null;
    }
}
