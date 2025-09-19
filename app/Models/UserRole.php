<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

class UserRole extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'role_id',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public $timestamps = true;

    protected static function booted()
    {
        static::creating(function ($userRole) {
            $userRole->created_at = Carbon::now('UTC');
            $userRole->updated_at = Carbon::now('UTC');
        });

        static::updating(function ($userRole) {
            $userRole->updated_at = Carbon::now('UTC');
        });

        static::restoring(function ($userRole) {
            $userRole->created_at = Carbon::now('UTC');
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

    // Relasi
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function role()
    {
        return $this->belongsTo(Role::class);
    }
}
