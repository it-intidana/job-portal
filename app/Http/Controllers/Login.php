<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;
use App\Models\MUser;

class Login extends Controller
{
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function index()
    {
        return view('pages.auth.index');
    }

    public function create()
    {
        return view('pages.auth.create');
    }

    public function authenticate(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = MUser::where('mu_email', $request->email)->first();

        if ($user && Hash::check($request->password, $user->mu_password)) {
            $user->update([
                'mu_last_login' => now(),
            ]);

            $sessionData = [
                'user_id' => $user->mu_id,
                'user_name' => $user->mu_name,
                'user_email' => $user->mu_email,
                'user_role' => $user->mu_role,
                'user_password' => $user->mu_password,
                'logged_in' => true,
            ];

            session($sessionData);

            Auth::login($user);
            Session::flash('message', 'Register Berhasil!');
            return redirect()->route('dashboard');
        }
        Session::flash('error', 'Register Gagal, coba lagi!');
        return back()->withErrors(['email' => 'Invalid credentials']);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
