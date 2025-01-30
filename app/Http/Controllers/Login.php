<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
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
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => [
                'required',
                'min:8',
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*[!@#$%^&*()_+\[\]{}|;:,.<>\/?\\-]).+$/'
            ],
        ], [
            'email.required' => 'Email perlu diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Masukkan Password.',
            'password.min' => 'Password mengandung 8 karakter.',
            'password.regex' => 'Password mengandung huruf besar, huruf kecil, dan spesial karakter seperti !@#$%^&*.',
        ]);

        if ($validator->fails()) {
            Session::flash('error', 'Login Gagal! Periksa kembali inputan anda.');
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $user = MUser::where('mu_email', $request->email)->first();

        if (!$user) {
            Session::flash('error', 'Email tidak ditemukan.');
            return back()->withErrors(['email' => 'Email tidak terdaftar.'])->withInput();
        }
    
        if (!Hash::check($request->password, $user->mu_password)) {
            Session::flash('error', 'Password salah.');
            return back()->withErrors(['password' => 'Password yang dimasukkan salah.'])->withInput();
        }

        if ($user && Hash::check($request->password, $user->mu_password)) {
            $sessionData = [
                'user_id' => $user->mu_id,
                'user_name' => $user->mu_name,
                'user_email' => $user->mu_email,
                'user_role' => $user->mu_role,
                'logged_in' => true,
            ];

            session($sessionData);

            if ($user->mu_role == 'RL3') {
                if (is_null($user->mu_last_login)) {
                    $user->update(['mu_last_login' => now()]);
                    Session::flash('message', 'Selamat datang! Silakan lengkapi profil Anda.');
                    return redirect()->route('profile');
                }

                Session::flash('message', 'Login Berhasil!');
                return redirect()->route('index');
            } else {
                $user->update(['mu_last_login' => now()]);
                return redirect()->route('dashboard');
            }
        }
        Session::flash('error', 'Email atau Password salah.');
        return back()->withErrors(['email' => 'Email atau Password tidak cocok.'])->withInput();
    }

    public function forgotPassword()
    {
        return view('pages.auth.forgotPassword');
    }

    public function forgotPasswordSubmit(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',            
        ], [
            'email.required' => 'Email perlu diisi.',
            'email.email' => 'Format email tidak valid.',            
        ]);

        if ($validator->fails()) {
            Session::flash('error', 'Kirim Email Gagal! Periksa kembali inputan anda.');
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $user = MUser::where('mu_email', $request->email)->first();

        if (!$user) {
            Session::flash('error', 'Email tidak ditemukan.');
            return back()->withErrors(['email' => 'Email tidak terdaftar.'])->withInput();
        }

        if ($user && Hash::check($request->password, $user->mu_password)) {
            $sessionData = [
                'user_id' => $user->mu_id,
                'user_name' => $user->mu_name,
                'user_email' => $user->mu_email,
                'user_role' => $user->mu_role,
                'logged_in' => true,
            ];

            session($sessionData);

            if (is_null($user->mu_last_login)) {
                Session::flash('message', 'Selamat datang! Silakan lengkapi profil Anda.');
                return redirect()->route('profile');
            }            

            Session::flash('message', 'Login Berhasil!');
            return redirect()->route('index');
        }
        Session::flash('error', 'Email atau Password salah.');
        return back()->withErrors(['email' => 'Email atau Password tidak cocok.'])->withInput();
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
