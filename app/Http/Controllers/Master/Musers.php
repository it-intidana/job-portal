<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\MUser;
use App\Models\PCommon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Session;

class Musers extends Controller
{
    public function listUser()
    {
        $users = MUser::getAllUserPIC();
        $defaultPassword = PCommon::where('pc_fieldcd', 'RP1')->value('pc_descrip');
        return view('pages.dashboard.master.user.index', compact('users', 'defaultPassword'));
    }

    public function createUser()
    {
        return view('pages.dashboard.master.user.add');
    }

    public function saveUser(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|max:50',
            'email' => [
                'required',
                'email',
                'unique:m_users,mu_email',
                'regex:/^[a-zA-Z0-9._%+-]+@(gmail\.com|yahoo\.com)$/'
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
            'email.regex' => 'Hanya email Gmail dan Yahoo yang diperbolehkan.',
            'password.required' => 'Masukkan Password.',
            'password.min' => 'Password harus minimal 8 karakter.',
            'password.max' => 'Password tidak boleh lebih dari 200 karakter.',
            'password.regex' => 'Password harus mengandung huruf besar, huruf kecil, dan spesial karakter seperti !@#$%^&*.',
            'password_confirm.required' => 'Masukkan konfirmasi password.',
            'password_confirm.same' => 'Konfirmasi password tidak cocok.',
        ]);

        if ($validator->fails()) {
            Session::flash('error', 'Gagal membuat user coba lagi!');
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $user = MUser::create([
            'mu_name' => $request->name,
            'mu_email' => $request->email,
            'mu_password' => Hash::make($request->password),
            'mu_role' => 'RL2',
        ]);

        if ($user) {
            Session::flash('message', 'Berhasil membuat user!');
            return redirect()->route('user.list');
        } else {
            Session::flash('error', 'Gagal membuat user coba lagi!');
            return redirect()->back()->withInput();
        }
    }

    public function resetPassword($id)
    {
        $user = MUser::find($id);

        if (!$user) {
            Session::flash('error', 'Pengguna tidak ditemukan.');
            return redirect()->route('user.list');
        }

        $password = PCommon::where('pc_fieldcd', 'RP1')->value('pc_descrip');

        if (!$password) {
            Session::flash('error', 'Nilai password default tidak ditemukan.');
            return redirect()->route('user.list');
        }

        $user->update([
            'password' => Hash::make($password),
        ]);

        Session::flash('message', 'Password berhasil direset.');
        return redirect()->route('user.list');
    }

    public function editUser($id)
    {
        $user = MUser::where('mu_id', $id)->first();
        return view('pages.dashboard.master.user.edit', compact('user'));
    }

    public function updateUser(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|max:50',
            'email' => [
                'required',
                'email',
                'unique:m_users,mu_email,' . $id . ',mu_id',
                'regex:/^[a-zA-Z0-9._%+-]+@(gmail\.com|yahoo\.com)$/'
            ],
        ], [
            'name.required' => 'Nama perlu diisi.',
            'name.max' => 'Nama tidak boleh lebih dari 50 karakter.',
            'email.required' => 'Email perlu diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar sebelumnya.',
            'email.regex' => 'Hanya email Gmail dan Yahoo yang diperbolehkan.',
        ]);

        if ($request->filled('password') || $request->filled('password_confirm')) {
            $passwordValidator = Validator::make($request->all(), [
                'password' => [
                    'required',
                    'min:8',
                    'max:200',
                    'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*[!@#$%^&*()_+\[\]{}|;:,.<>\/?\\-]).+$/'
                ],
                'password_confirm' => 'required|same:password',
            ], [
                'password.required' => 'Masukkan Password.',
                'password.min' => 'Password harus minimal 8 karakter.',
                'password.max' => 'Password tidak boleh lebih dari 200 karakter.',
                'password.regex' => 'Password harus mengandung huruf besar, huruf kecil, dan spesial karakter seperti !@#$%^&*.',
                'password_confirm.required' => 'Masukkan konfirmasi password.',
                'password_confirm.same' => 'Konfirmasi password tidak cocok.',
            ]);

            if ($passwordValidator->fails()) {
                return redirect()->back()
                    ->withErrors($passwordValidator)
                    ->withInput();
            }
        }

        if ($validator->fails()) {
            Session::flash('error', 'Gagal memperbarui user!');
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $user = MUser::where('mu_id', $id)->first();

        $user->update([
            'mu_name' => $request->name,
            'mu_email' => $request->email,
            'mu_password' => Hash::make($request->password),
        ]);

        if ($user) {
            Session::flash('message', 'Berhasil mengupdate user!');
            return redirect()->route('user.list');
        } else {
            Session::flash('error', 'Gagal membuat user coba lagi!');
            return redirect()->back()->withInput();
        }
    }

    public function deleteUser(Request $request, $id)
    {        
        $user = MUser::where('mu_id', $id)->first();

        if (!$user) {
            Session::flash('error', 'Pengguna tidak ditemukan.');
            return redirect()->route('user.list');
        }

        $user->update([
            'mu_deleted_at' => now(),
        ]);

        if ($user) {
            Session::flash('message', 'Berhasil menghapus user!');
            return redirect()->route('user.list');
        } else {
            Session::flash('error', 'Gagal membuat user coba lagi!');
            return redirect()->back()->withInput();
        }
    }
}
