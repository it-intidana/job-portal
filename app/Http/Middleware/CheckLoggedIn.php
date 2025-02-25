<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckLoggedIn
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        if (!session()->get('logged_in')) {
            return redirect()->route('login');
        }

        $userId = session('user_id');
        $user = \App\Models\MUser::find($userId);
        if ($user && $user->mu_role === 'RL3' && $user->mu_verify == 0) {
            return redirect()->route('verifyEmail')->with('error', 'Silakan verifikasi email anda terlebih dahulu.');
        }

        return $next($request);
    }
}

