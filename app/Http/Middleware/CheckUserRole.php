<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckUserRole
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        $userRole = session()->get('user_role');

        if (in_array($userRole, $roles)) {
            return $next($request);
        }

        return response()->view('layout.main.404', [], 404);
    }
}
