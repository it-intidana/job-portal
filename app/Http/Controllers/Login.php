<?php

namespace App\Http\Controllers;

use App\Models\TLogEmail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;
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
            'email' => [
                'required',
                'email',
                'regex:/^[a-zA-Z0-9._%+-]+@(gmail\.com|yahoo\.com)$/'
            ],
            'password' => [
                'required',
                'min:8',
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*[!@#$%^&*()_+\[\]{}|;:,.<>\/?\\-]).+$/'
            ],
        ], [
            'email.required' => 'Email perlu diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.regex' => 'Hanya email Gmail dan Yahoo yang diperbolehkan.',
            'password.required' => 'Masukkan Password.',
            'password.min' => 'Password mengandung 8 karakter.',
            'password.regex' => 'Password mengandung huruf besar, huruf kecil, dan spesial karakter seperti !@#$%^&*.',
        ]);

        if ($validator->fails()) {
            Session::flash('error', 'Login Gagal! Periksa kembali inputan Anda.');
            return redirect()->back()->withErrors($validator)->withInput();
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

        $sessionData = [
            'user_id' => $user->mu_id,
            'user_name' => $user->mu_name,
            'user_email' => $user->mu_email,
            'user_role' => $user->mu_role,
            'user_verify' => $user->mu_verify,
            'logged_in' => true,
        ];

        session($sessionData);

        if ($user->mu_role == 'RL3' && $user->mu_verify == 0) {
            $lastVerification = TLogEmail::where('tle_useride', $user->mu_id)
                ->latest('created_at')
                ->first();

            if (!$lastVerification || now()->diffInMinutes($lastVerification->created_at) > 60) {
                $verificationCode = mt_rand(100000, 999999);

                TLogEmail::create([
                    'tle_useride' => $user->mu_id,
                    'tle_keterangan' => "Kode verifikasi telah dikirim ke {$user->mu_email}",
                    "tle_code" => $verificationCode
                ]);

                $emailData = [
                    'name' => $user->mu_name,
                    'email' => $user->mu_email,
                    'verification_code' => $verificationCode,
                ];

                try {
                    Mail::send('pages.auth.verifyTemplate', $emailData, function ($message) use ($emailData) {
                        $message->to($emailData['email'], $emailData['name'])
                            ->subject('Verifikasi Email - Job Portal BPR Intidana');
                        $message->from(env('MAIL_FROM_ADDRESS'), env('MAIL_FROM_NAME'));
                    });

                    Session::flash('info', 'Kode verifikasi telah dikirim ke email Anda.');
                } catch (\Exception $e) {
                    \Log::error('Mail Error: ' . $e->getMessage());
                    Session::flash('error', 'Terjadi kesalahan saat mengirim email. Silakan coba lagi.');
                    return redirect()->back();
                }
            } else {
                Session::flash('info', 'Kode verifikasi telah dikirim sebelumnya. Cek email Anda.');
            }

            return redirect()->route('verifyEmail');
        }

        if ($user->mu_role == 'RL3' && $user->mu_verify == 1) {
            Session::flash('message', 'Login Berhasil!');
            return redirect()->route('index');
        }

        $user->update(['mu_last_login' => now()]);
        return redirect()->route('dashboard');
    }

    public function forgotPassword()
    {
        return view('pages.auth.forgotPassword');
    }

    public function verifyEmail()
    {
        return view('pages.auth.verify');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
