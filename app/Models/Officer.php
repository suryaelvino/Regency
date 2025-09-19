<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

/**
 * App\Models\Officer
 *
 * @property int $id
 * @property string $full_name
 * @property string $position
 * @property string|null $avatar_url
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property Carbon|null $deleted_at
 */
class Officer extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'full_name',
        'position',
        'avatar_url',
    ];

    protected $casts = [
        'id'         => 'integer',
        'full_name'  => 'string',
        'position'   => 'string',
        'avatar_url' => 'string',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public $timestamps = true;

    protected static function booted()
    {
        static::creating(function ($officer) {
            $officer->created_at = Carbon::now('UTC');
            $officer->updated_at = Carbon::now('UTC');
        });

        static::updating(function ($officer) {
            $officer->updated_at = Carbon::now('UTC');
        });

        static::restoring(function ($officer) {
            $officer->created_at = Carbon::now('UTC');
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
