<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  mixed ...$roleIds
     * @return mixed
     */
    public function handle(Request $request, Closure $next, ...$roleIds)
    {
        self::check(...$roleIds); // reusable
        return $next($request);
    }

    /**
     * Static method supaya bisa dipakai di mana saja
     */
    public static function check(...$roleIds)
    {
        $userRoleIds = array_map('intval', session('user_roles', []));
        $roleIds = array_map('intval', $roleIds);

        if (empty($userRoleIds)) {
            abort(403);
        }

        if (count(array_intersect($userRoleIds, $roleIds)) === 0) {
            abort(403);
        }

        // log ke terminal / storage/logs/laravel.log
        Log::info('CheckRole::check', [
            'user_role_ids' => $userRoleIds,
            'required_role_ids' => $roleIds,
            'intersect' => array_intersect($userRoleIds, $roleIds)
        ]);

        return true;
    }

}
