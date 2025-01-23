<?php

namespace App\Http\Controllers;

use App\Models\PCommon;
use App\Models\MUser;
use App\Models\TImages;
use App\Models\TUserDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Session;

class User extends Controller
{
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|max:50',
            'email' => [
                'required',
                'email',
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
        $userId = session('user_id');
        $userImage = TImages::where('ti_user_id', $userId)->first();
        $profileImage = $userImage ? asset('images/profile/' . $userImage->ti_url) : asset('images/default-profile.png');
        return view('pages.main.user.guest.profile', compact('profileImage'));
    }

    public function updateProfile(Request $request)
    {
        $userId = session('user_id');
        $validator = Validator::make($request->all(), [
            'name' => 'required|max:50',
            'email' => [
                'required',
                'email',
                'unique:m_users,mu_email'
            ],
            'mobile' => 'required',            
        ], [
            'name.required' => 'Nama perlu diisi.',
            'name.max' => 'Nama tidak boleh lebih dari 50 karakter.',
            'email.required' => 'Email perlu diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar sebelumnya.',
            'mobile.required' => 'No handphone perlu diisi.',            
        ]);

        if ($validator->fails()) {
            Session::flash('error', 'Update profile gagal, coba lagi!');
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $userDetail = MUser::where('mu_id', $userId)->first();       

            $userDetail->update([
                'mu_name' => $request->name,
                'mu_email' => $request->email,
                'mu_mobile' => $request->mobile,
                'updated_at' => now()
            ]);

        Session::flash('message', 'Profile berhasil diperbarui!');
        return redirect()->route('profile');
    }

    public function accountDetail()
    {
        $educations = PCommon::where('pc_fieldnm', 'EDUCATION')->get();
        $maritalStatuses = PCommon::where('pc_fieldnm', 'MARRIED')->get();
        $experiences = PCommon::where('pc_fieldnm', 'EXPERIENCE')->get();

        $userId = session('user_id');
        $userDetail = TUserDetail::where('tsd_user_id', $userId)->first();

        return view('pages.main.user.guest.accountDetail', compact('educations', 'maritalStatuses', 'experiences', 'userDetail'));
    }

    public function imageUser(Request $request)
    {
        $userId = session('user_id');

        $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png',
        ], [
            'image.required' => 'Gambar harus diunggah.',
            'image.image' => 'File harus berupa gambar.',
            'image.mimes' => 'Hanya diperbolehkan format jpg, jpeg, dan png.',
        ]);

        $userImage = TImages::firstOrNew(['ti_user_id' => $userId]);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $randomName = uniqid() . '.' . $file->getClientOriginalExtension();

            $file->move(public_path('images/profile'), $randomName);

            if ($userImage->exists && file_exists(public_path('images/profile/' . $userImage->ti_url))) {
                unlink(public_path('images/profile/' . $userImage->ti_url));
            }

            $userImage->ti_image = $file->getClientOriginalName();
            $userImage->ti_url = $randomName;
            $userImage->save();

            return redirect()->back()->with('message', 'Berhasil mengupload foto profile!');
        }

        return redirect()->back()->with('error', 'Gagal upload foto profile.');
    }


    public function updateAccount(Request $request)
    {
        $userId = session('user_id');
        $validator = Validator::make($request->all(), [
            'umur' => 'required',
            'gender' => 'required',
            'education' => 'required',
            'married' => 'required',
            'experience' => 'required',
            'salary' => 'required',
            'alamat' => 'required',
        ], [
            'umur.required' => 'Umur perlu diisi.',
            'gender.required' => 'Jenis Kelamin perlu diisi.',
            'education.required' => 'Pendidikan terakhir perlu diisi.',
            'married.required' => 'Status pernikahan perlu diisi.',
            'experience.required' => 'Pengalaman perlu diisi.',
            'salary.required' => 'Ekspektasi gaji perlu diisi.',
            'alamat.required' => 'Alamat perlu diisi.',
        ]);

        if ($validator->fails()) {
            Session::flash('error', 'Update akun gagal, coba lagi!');
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $userDetail = TUserDetail::where('tsd_user_id', $userId)->first();
        $request->merge([
            'salary' => str_replace('.', '', $request->salary)
        ]);

        if ($userDetail) {
            $userDetail->update([
                'tsd_umur' => $request->umur,
                'tsd_gender' => $request->gender,
                'tsd_education' => $request->education,
                'tsd_married' => $request->married,
                'tsd_experience' => $request->experience,
                'tsd_salary' => $request->salary,
                'tsd_alamat' => $request->alamat,
                'updated_at' => now()
            ]);
        } else {
            TUserDetail::create([
                'tsd_user_id' => $userId,
                'tsd_umur' => $request->umur,
                'tsd_gender' => $request->gender,
                'tsd_education' => $request->education,
                'tsd_married' => $request->married,
                'tsd_experience' => $request->experience,
                'tsd_salary' => $request->salary,
                'tsd_alamat' => $request->alamat,
            ]);
        }

        Session::flash('message', 'Data berhasil diperbarui!');
        return redirect()->route('accountDetail');
    }
}
