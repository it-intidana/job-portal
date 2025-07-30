<?php

namespace App\Http\Controllers;

use App\Models\Majors;
use App\Models\PCommon;
use App\Models\MUser;
use App\Models\TFiles;
use App\Models\TImages;
use App\Models\TJobApply;
use App\Models\TLogEmail;
use App\Models\TUserDetail;
use App\Models\University;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class User extends Controller
{
    public function register(Request $request)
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

    public function forgotPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:m_users,mu_email',
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.exists' => 'Email tidak ditemukan.',
        ]);

        $user = MUser::where('mu_email', $request->email)->first();

        if (!$user) {
            Session::flash('message', 'Pengguna dengan email tersebut tidak ditemukan!');
            return redirect()->back();
        }

        // Generate random password
        $randomPassword = $this->generateRandomPassword();

        $user->update([
            'mu_password' => Hash::make($randomPassword),
            'mu_last_login' => null,
        ]);

        $emailData = [
            'name' => $user->mu_name,
            'email' => $user->mu_email,
            'password' => $randomPassword,
        ];

        try {
            Mail::send('pages.auth.forgotTemplate', $emailData, function ($message) use ($emailData) {
                $message->to($emailData['email'], $emailData['name'])
                    ->subject('Forgot Password - Job Portal BPR Intidana');
                $message->from(env('MAIL_FROM_ADDRESS'), env('MAIL_FROM_NAME'));
            });

            Session::flash('message', 'Password baru telah dikirim ke email Anda!');
            return redirect()->route('login');
        } catch (\Exception $e) {
            \Log::error('Mail Error: ' . $e->getMessage());
            Session::flash('error', 'Terjadi kesalahan saat mengirim email. Silakan coba lagi.');
            return redirect()->back();
        }
    }

    private function generateRandomPassword()
    {
        $upperCase = Str::random(2);
        $lowerCase = Str::lower(Str::random(4));
        $number = mt_rand(10, 99);
        $specialCharacter = "!@#$%^&*()_+[]{}|;:,.<>\/?-";
        $special = substr(str_shuffle($specialCharacter), 0, 2);

        return str_shuffle($upperCase . $lowerCase . $number . $special);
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
        return redirect()->back();
    }

    public function verifyEmail(Request $request)
    {
        $request->validate([
            'verification_code' => 'required|digits:6',
        ], [
            'verification_code.required' => 'Kode verifikasi wajib diisi.',
            'verification_code.digits' => 'Kode verifikasi harus 6 digit.',
        ]);

        $user = MUser::where('mu_id', session('user_id'))->first();

        if (!$user) {
            Session::flash('error', 'Pengguna tidak ditemukan.');
            return redirect()->route('login');
        }

        $logEmail = TLogEmail::where('tle_useride', $user->mu_id)
            ->latest('created_at')
            ->first();

        if (!$logEmail || $logEmail->tle_code !== $request->verification_code) {
            Session::flash('error', 'Kode verifikasi salah atau tidak ditemukan.');
            return redirect()->route('verifyEmail');
        }

        if (now()->diffInMinutes($logEmail->created_at) > 60) {
            Session::flash('error', 'Kode verifikasi telah kedaluwarsa.');
            return redirect()->route('verifyEmail');
        }

        $user->update([
            'mu_verify' => 1,
            'mu_last_login' => now()
        ]);
        Session::flash('message', 'Selamat datang! Silakan lengkapi profil Anda!.');
        return redirect()->route('profile');
    }

    public function resendVerifyEmail(Request $request)
    {
        $user = MUser::where('mu_id', session('user_id'))->first();

        if (!$user) {
            return response()->json(['error' => 'User not found.'], 404);
        }

        $lastVerification = TLogEmail::where('tle_useride', $user)
            ->latest('created_at')
            ->first();

        if ($lastVerification && now()->diffInMinutes($lastVerification->created_at) <= 60) {
            return response()->json(['message' => 'Kode sudah dikirim. Coba lagi nanti.'], 429);
        }

        $verificationCode = mt_rand(100000, 999999);

        TLogEmail::create([
            'tle_useride' => $user->mu_id,
            'tle_keterangan' => "Kode verifikasi ulang telah dikirim ke {$user->mu_email}",
            'tle_code' => $verificationCode,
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

            return response()->json(['message' => 'Kode verifikasi dikirim!']);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Gagal mengirim email.'], 500);
        }
    }

    // user public
    public function profileUser()
    {
        $userId = session('user_id');
        $user = MUser::where('mu_id', $userId)->first();
        $userImage = TImages::where('ti_user_id', $userId)->first();
        $profileImage = $userImage ? asset('images/profile/' . $userImage->ti_url) : asset('images/default-profile.png');
        return view('pages.main.user.profile', compact('user', 'profileImage'));
    }

    public function updateProfile(Request $request)
    {
        $userId = session('user_id');
        $validator = Validator::make($request->all(), [
            'name' => 'required|max:50',
            'email' => [
                'required',
                'email',
                Rule::unique('m_users', 'mu_email')->ignore($userId, 'mu_id')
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
        return redirect()->back();
    }

    public function accountDetail()
    {
        $educations = PCommon::where('pc_fieldnm', 'EDUCATION')->get();
        $maritalStatuses = PCommon::where('pc_fieldnm', 'JOINNOTICE')->get();
        $experiences = PCommon::where('pc_fieldnm', 'EXPERIENCE')->get();

        $userId = session('user_id');
        $userDetail = TUserDetail::where('tsd_user_id', $userId)->first();
        $userFile = TFiles::where('tf_user_id', $userId)->first();

        $universityName = University::where('univ_id', $userDetail->tsd_university)
            ->value('nama_universitas');

        $majorName = Majors::where('jurusan_id', $userDetail->tsd_major)
            ->value('nama_jurusan');

        $user = MUser::where('mu_id', $userId)->first();
        $userImage = TImages::where('ti_user_id', $userId)->first();
        $profileImage = $userImage ? asset('images/profile/' . $userImage->ti_url) : asset('images/default-profile.png');

        return view('pages.main.user.accountDetail', compact('user', 'profileImage', 'educations', 'maritalStatuses', 'experiences', 'userDetail', 'userFile', 'universityName', 'majorName'));
    }

    public function imageUser(Request $request)
    {
        $userId = session('user_id');
        $request->validate([
            'croppedImage' => 'required|string',
        ], [
            'croppedImage.required' => 'Gambar harus diunggah.',
            'croppedImage.string' => 'Format gambar tidak valid.',
        ]);

        $userImage = TImages::firstOrNew(['ti_user_id' => $userId]);

        $croppedImage = $request->input('croppedImage');

        $croppedImage = str_replace('data:image/png;base64,', '', $croppedImage);
        $croppedImage = str_replace(' ', '+', $croppedImage);

        $randomName = uniqid() . '.png';

        \File::put(public_path('images/profile/' . $randomName), base64_decode($croppedImage));

        if ($userImage->exists && file_exists(public_path('images/profile/' . $userImage->ti_url))) {
            unlink(public_path('images/profile/' . $userImage->ti_url));
        }

        $userImage->ti_image = $randomName;
        $userImage->ti_url = $randomName;
        $userImage->save();

        return redirect()->back()->with('message', 'Berhasil mengupload foto profile!');
    }

    public function updateAccount(Request $request)
    {
        $userId = session('user_id');
        $validator = Validator::make($request->all(), [
            'umur' => 'required',
            'gender' => 'required',
            'education' => 'required',
            'joinNotice' => 'required',
            'university_id' => 'required',
            'majors_id' => 'required',
            'gpa' => 'required',
            'experience' => 'required',
            'salary' => 'required',
            'alamat' => 'required',

        ], [
            'umur.required' => 'Age perlu diisi.',
            'gender.required' => 'Gender perlu diisi.',
            'university_id.required' => 'Universitas perlu diisi.',
            'majors_id.required' => 'Jurusan perlu diisi.',
            'gpa.required' => 'IPK perlu diisi.',
            'education.required' => 'Pendidikan terakhir perlu diisi.',
            'joinNotice.required' => 'Waktu join perlu diisi.',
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
                'tsd_university' => $request->university_id,
                'tsd_major' => $request->majors_id,
                'tsd_gpa' => $request->gpa,
                'tsd_education' => $request->education,
                'tsd_join_notice' => $request->joinNotice,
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
                'tsd_university' => $request->university_id,
                'tsd_major' => $request->majors_id,
                'tsd_gpa' => $request->gpa,
                'tsd_education' => $request->education,
                'tsd_join_notice' => $request->joinNotice,
                'tsd_experience' => $request->experience,
                'tsd_salary' => $request->salary,
                'tsd_alamat' => $request->alamat,
            ]);
        }

        if ($request->hasFile('cv')) {
            $file = $request->file('cv');
            $originalName = $file->getClientOriginalName();
            $randomName = uniqid() . '.' . $file->getClientOriginalExtension();
            $file->storeAs('files/cv', $randomName, 'public');

            $existingFile = TFiles::where('tf_user_id', $userId)->first();

            if ($existingFile) {
                $oldFilePath = storage_path('app/public/files/cv/' . $existingFile->tf_url);
                if (file_exists($oldFilePath)) {
                    unlink($oldFilePath);
                }

                $existingFile->update([
                    'tf_filename' => $originalName,
                    'tf_url' => $randomName,
                    'updated_at' => now()
                ]);
            } else {
                TFiles::create([
                    'tf_user_id' => $userId,
                    'tf_filename' => $originalName,
                    'tf_url' => $randomName,
                ]);
            }
        }
        Session::flash('message', 'Data berhasil diperbarui!');
        return redirect()->route('accountDetail');
    }

    public function downloadCV($id)
    {
        $file = TFiles::find($id);

        if ($file) {
            $filePath = storage_path('app/public/files/cv/' . $file->tf_url);

            if (file_exists($filePath)) {
                return response()->download($filePath, $file->tf_filename);
            } else {
                Session::flash('error', 'File tidak ditemukan di server!');
                return redirect()->back();
            }
        } else {
            Session::flash('error', 'File tidak ditemukan di database!');
            return redirect()->back();
        }
    }

    public function deleteCV(Request $request)
    {
        $fileId = $request->input('file_id');
        $file = TFiles::find($fileId);

        if ($file) {
            $filePath = storage_path('app/public/files/cv/' . $file->tf_url);
            if (file_exists($filePath)) {
                unlink($filePath);
            }
            $file->delete();
            Session::flash('message', 'File CV berhasil dihapus!');
        } else {
            Session::flash('error', 'File CV tidak ditemukan!');
        }

        return redirect()->back();
    }

    public function listJobUser()
    {
        $userId = session('user_id');
        $user = MUser::where('mu_id', $userId)->first();
        $userImage = TImages::where('ti_user_id', $userId)->first();
        $profileImage = $userImage ? asset('images/profile/' . $userImage->ti_url) : asset('images/default-profile.png');
        $jobList = TJobApply::getAllJobApplyUser($userId);
        return view('pages.main.user.job_apply', compact('user', 'profileImage', 'jobList'));
    }

    public function searchUniversity(Request $request)
    {
        $search = $request->query('q');
        $university = University::where('nama_universitas', 'LIKE', "%{$search}%")->get();
        return response()->json($university);
    }

    public function searchMajor(Request $request)
    {
        $search = $request->query('q');
        $majors = Majors::where('nama_jurusan', 'LIKE', "%{$search}%")->get();
        return response()->json($majors);
    }

    // user internal
    public function profileUserPIC()
    {
        $userId = session('user_id');
        $user = MUser::where('mu_id', $userId)->first();
        $userImage = TImages::where('ti_user_id', $userId)->first();
        $profileImage = $userImage ? asset('images/profile/' . $userImage->ti_url) : asset('images/default-profile.png');
        return view('pages.dashboard.user.profile', compact('user', 'profileImage'));
    }
}
