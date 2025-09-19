<?php

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

/**
 * App\Models\Session
 *
 * @property int $id
 * @property int $user_id
 * @property string $token
 * @property string|null $ip_address
 * @property string|null $user_agent
 * @property Carbon|null $expires_at
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property-read \App\Models\User $user
 */

class UserSession extends Model
{
    protected $fillable = [
        'user_id',
        'refresh_token',
        'ip_address',
        'user_agent',
        'expires_at',
    ];

    protected $casts = [
        'id'            => 'integer',
        'user_id'       => 'integer',
        'refresh_token' => 'string',
        'ip_address'    => 'string',
        'user_agent'    => 'string',
        'expires_at'    => 'datetime',
        'created_at'    => 'datetime',
        'updated_at'    => 'datetime',
    ];

    public $timestamps = true;

    protected static function booted()
    {
        static::creating(function ($session) {
            $session->created_at = Carbon::now('UTC');
            $session->updated_at = Carbon::now('UTC');
        });

        static::updating(function ($session) {
            $session->updated_at = Carbon::now('UTC');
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

    public function getExpiresAtAttribute($date)
    {
        return $date ? Carbon::parse($date)->setTimezone('UTC') : null;
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
