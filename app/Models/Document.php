<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

/**
 * App\Models\Document
 *
 * @property int $id
 * @property string $title
 * @property string|null $file_url
 * @property Carbon $created_at
 * @property Carbon $updated_at
 */
class Document extends Model
{
    protected $fillable = [
        'title',
        'file_url',
    ];

    protected $casts = [
        'id'         => 'integer',
        'title'      => 'string',
        'file_url'   => 'string',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public $timestamps = true;

    protected static function booted()
    {
        static::creating(function ($document) {
            $document->created_at = Carbon::now('UTC');
            $document->updated_at = Carbon::now('UTC');
        });

        static::updating(function ($document) {
            $document->updated_at = Carbon::now('UTC');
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
}
