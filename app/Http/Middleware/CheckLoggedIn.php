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

        $user = auth()->user();
        if ($user && $user->role === 'RL3' && $user->email_verified == 0) {
            return redirect()->route('verifyEmail')->with('error', 'Silakan verifikasi email anda terlebih dahulu.');
        }

        return $next($request);
    }
}

