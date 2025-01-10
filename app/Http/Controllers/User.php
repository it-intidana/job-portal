<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MUser;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Support\Facades\Session;

class User extends Controller
{
    public function register(Request $request)
    {
        // Validasi input
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:m_users,mu_email',
            'password' => 'required|string|min:6',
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
            'mu_role' => 'Guest',
        ]);

        if ($user) {            
            Session::flash('message', 'Register Berhasil!');
            return redirect()->route('login');
        } else {
            Session::flash('error', 'Register Gagal, coba lagi!');
            return redirect()->back()->withInput();
        }
    }
}
