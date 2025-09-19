<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

/**
 * App\Models\Village
 *
 * @property int $id
 * @property string $name
 * @property string|null $image_url
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property Carbon|null $deleted_at
 */
class Village extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'image_url',
    ];

    protected $casts = [
        'id'         => 'integer',
        'name'       => 'string',
        'image_url'  => 'string',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public $timestamps = true;

    protected static function booted()
    {
        static::creating(function ($village) {
            $village->created_at = Carbon::now('UTC');
            $village->updated_at = Carbon::now('UTC');
        });

        static::updating(function ($village) {
            $village->updated_at = Carbon::now('UTC');
        });

        static::restoring(function ($village) {
            $village->created_at = Carbon::now('UTC');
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
}
