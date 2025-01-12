<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MUser;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;

class User extends Controller
{
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|max:50',
            'email' => [
                'required',
                'email',
                'max:50',
                'unique:m_users,mu_email'
            ],
            'password' => [
                'required',
                'min:8',
                'max:200',
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*[!@#$%^&*()_+\[\]{}|;:,.<>\/?\\-]).+$/'
            ],
            'password_confirm' => 'required|same:password',
        ], [
            'name.required' => 'Nama perlu diisi.',
            'name.max' => 'Nama tidak boleh lebih dari 50 karakter.',
            'email.required' => 'Email perlu diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar sebelumnya.',
            'password.required' => 'Masukkan Password.',
            'password.min' => 'Password harus minimal 8 karakter.',
            'password.max' => 'Password tidak boleh lebih dari 200 karakter.',
            'password.regex' => 'Password harus mengandung huruf besar, huruf kecil, dan spesial karakter seperti !@#$%^&*.',
            'password_confirm.required' => 'Masukkan konfirmasi password.',
            'password_confirm.same' => 'Konfirmasi password tidak cocok.',
        ]);

        if ($validator->fails()) {
            Session::flash('error', 'Register Gagal, coba lagi!');
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $user = MUser::create([
            'mu_name' => $request->name,
            'mu_email' => $request->email,
            'mu_password' => Hash::make($request->password),
            'mu_role' => 'RL3',
        ]);

        if ($user) {
            Session::flash('message', 'Register Berhasil!');
            return redirect()->route('login');
        } else {
            Session::flash('error', 'Register Gagal, coba lagi!');
            return redirect()->back()->withInput();
        }
    }

    public function resetPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'password_old' => 'required',
            'password' => [
                'required',
                'min:8',
                'max:200',
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*[!@#$%^&*()_+\[\]{}|;:,.<>\/?\\-]).+$/'
            ],
            'password_confirm' => 'required|same:password',
        ], [
            'password_old.required' => 'Masukkan Password Lama.',
            'password.required' => 'Masukkan Password Baru.',
            'password.min' => 'Password Baru harus minimal 8 karakter.',
            'password.max' => 'Password Baru tidak boleh lebih dari 200 karakter.',
            'password.regex' => 'Password Baru harus mengandung huruf besar, huruf kecil, dan spesial karakter seperti !@#$%^&*.',
            'password_confirm.required' => 'Masukkan Konfirmasi Password.',
            'password_confirm.same' => 'Konfirmasi Password tidak cocok.',
        ]);

        if ($validator->fails()) {
            Session::flash('error', 'Ubah Password Gagal, coba lagi!');
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $userId = session()->get('user_id');
        $user = MUser::find($userId);

        if (!Hash::check($request->password_old, $user->mu_password)) {
            return back()->withErrors(['password_old' => 'Password Lama tidak cocok.'])->withInput();
        }

        if (Hash::check($request->password, $user->mu_password)) {
            return back()->withErrors(['password' => 'Password Baru tidak boleh sama dengan Password Lama.'])->withInput();
        }

        $user->update([
            'mu_password' => Hash::make($request->password),
            'updated_at' => now(),
        ]);

        Session::flash('message', 'Password berhasil diubah!');
        return redirect()->route('profile');
    }

    public function profileUser()
    {
        return view('pages.main.user.guest.profile');
    }
}
