<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\MJob;
use App\Models\PCommon;
use App\Models\TJobApply;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Session;

class Mjobs extends Controller
{
    public function listJob()
    {
        $job = MJob::getAllJob();
        foreach ($job as $j) {
            $j->candidate_count = TJobApply::where('tja_job_id', $j->mj_id)->count();
        }
        return view('pages.dashboard.master.job.index', compact('job'));
    }

    public function createJob()
    {
        $jobLocation = PCommon::jobLocation();
        $jobType = PCommon::jobType();
        $jobCategory = PCommon::jobCategory();
        $jobExperience = PCommon::jobExperience();
        return view('pages.dashboard.master.job.create', compact('jobLocation', 'jobType', 'jobCategory', 'jobExperience'));
    }

    public function saveJob(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required',
            'location' => 'required',
            'jobType' => 'required',
            'gajiStart' => 'required',
            'gajiEnd' => 'required',
            'showGaji' => 'required',
            'category' => 'required',
            'experience' => 'required',
            'startDate' => 'required',
            'endDate' => 'required',
            'description' => 'required',
            'responsibility' => 'required',
            'kualifikasi' => 'required',
            'benefit' => 'required',

        ], [
            'title.required' => 'Nama lowongan perlu diisi.',
            'location.required' => 'Lokasi pekerjaan perlu diisi.',
            'jobType.required' => 'Status Karyawan perlu dipilih.',
            'gajiStart.required' => 'Minimal gaji perlu diisi.',
            'gajiEnd.required' => 'Maksimal  gaji perlu diisi.',
            'showGaji.required' => 'Menampilkan upah pekerjaan perlu dipilih.',
            'category.required' => 'Kategori pekerjaan perlu dipilih.',
            'experience.required' => 'Minimal pengalaman pekerjaan perlu dipilih.',
            'startDate.required' => 'Tanggal awal lowongan perlu diisi.',
            'endDate.required' => 'Tanggal akhir lowongan perlu diisi.',
            'description.required' => 'Deskripsi pekerjaan perlu diisi.',
            'responsibility.required' => 'Responsibilitas pekerjaan perlu diisi.',
            'kualifikasi.required' => 'Kualifikasi pekerjaan perlu diisi.',
            'benefit.required' => 'Benefit pekerjaan perlu diisi.',
        ]);

        if ($validator->fails()) {
            Session::flash('error', 'Gagal membuat pekerjaan!');
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $status = ($request->action == 'A') ? 0 : 1;

        $job = MJob::create([
            'mj_title' => $request->title,
            'mj_location' => $request->location,
            'mj_type_job' => $request->jobType,
            'mj_gaji_start' => str_replace('.', '', $request->gajiStart),
            'mj_gaji_end' => str_replace('.', '', $request->gajiEnd),
            'mj_gaji_show' => $request->showGaji,
            'mj_category' => $request->category,
            'mj_experience' => $request->experience,
            'mj_start_date' => $request->startDate,
            'mj_end_date' => $request->endDate,
            'mj_status' => $status,
            'mj_description' => $request->description,
            'mj_responsibility' => $request->responsibility,
            'mj_kualifikasi' => $request->kualifikasi,
            'mj_benefits' => $request->benefit,
            'mj_useride' => session('user_id'),
        ]);

        if ($job) {
            Session::flash('message', 'Berhasil membuat pekerjaan!');
            return redirect()->route('job.list');
        } else {
            Session::flash('error', 'Gagal membuat pekerjaan coba lagi!');
            return redirect()->back()->withInput();
        }
    }

    public function editJob($id)
    {
        $job = MJob::find($id);

        if (!$job) {
            Session::flash('error', 'Pekerjaan tidak ditemukan.');
            return redirect()->route('job.list');
        }

        $jobLocation = PCommon::jobLocation();
        $jobType = PCommon::jobType();
        $jobCategory = PCommon::jobCategory();
        $jobExperience = PCommon::jobExperience();
        return view('pages.dashboard.master.job.edit', compact('job', 'jobLocation', 'jobType', 'jobCategory', 'jobExperience'));
    }

    public function updateJob(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required',
            'location' => 'required',
            'jobType' => 'required',
            'gajiStart' => 'required',
            'gajiEnd' => 'required',
            'showGaji' => 'required',
            'category' => 'required',
            'experience' => 'required',
            'startDate' => 'required',
            'endDate' => 'required',
            'description' => 'required',
            'responsibility' => 'required',
            'kualifikasi' => 'required',
            'benefit' => 'required',

        ], [
            'title.required' => 'Nama lowongan perlu diisi.',
            'location.required' => 'Lokasi pekerjaan perlu diisi.',
            'jobType.required' => 'Status Karyawan perlu dipilih.',
            'gajiStart.required' => 'Minimal gaji perlu diisi.',
            'gajiEnd.required' => 'Maksimal  gaji perlu diisi.',
            'showGaji.required' => 'Menampilkan upah pekerjaan perlu dipilih.',
            'category.required' => 'Kategori pekerjaan perlu dipilih.',
            'experience.required' => 'Minimal pengalaman pekerjaan perlu dipilih.',
            'startDate.required' => 'Tanggal awal lowongan perlu diisi.',
            'endDate.required' => 'Tanggal akhir lowongan perlu diisi.',
            'description.required' => 'Deskripsi pekerjaan perlu diisi.',
            'responsibility.required' => 'Responsibilitas pekerjaan perlu diisi.',
            'kualifikasi.required' => 'Kualifikasi pekerjaan perlu diisi.',
            'benefit.required' => 'Benefit pekerjaan perlu diisi.',
        ]);

        if ($validator->fails()) {
            Session::flash('error', 'Gagal memperbarui pekerjaan!');
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $job = MJob::find($id);
        if (!$job) {
            return redirect()->route('job.list')->with('error', 'Pekerjaan tidak ditemukan.');
        }

        $job->update([
            'mj_title' => $request->title,
            'mj_location' => $request->location,
            'mj_type_job' => $request->jobType,
            'mj_gaji_start' => str_replace('.', '', $request->gajiStart),
            'mj_gaji_end' => str_replace('.', '', $request->gajiEnd),
            'mj_gaji_show' => $request->showGaji,
            'mj_category' => $request->category,
            'mj_experience' => $request->experience,
            'mj_start_date' => $request->startDate,
            'mj_end_date' => $request->endDate,
            'mj_description' => $request->description,
            'mj_responsibility' => $request->responsibility,
            'mj_kualifikasi' => $request->kualifikasi,
            'mj_benefits' => $request->benefit,
            'mj_userupde' => session('user_id'),
        ]);

        Session::flash('message', 'Berhasil mengupdate pekerjaan!');
        return redirect()->route('job.list');
    }

    public function duplicateJob($id)
    {
        $job = MJob::find($id);

        if (!$job) {
            Session::flash('error', 'Pekerjaan tidak ditemukan.');
            return redirect()->route('job.list');
        }

        $jobLocation = PCommon::jobLocation();
        $jobType = PCommon::jobType();
        $jobCategory = PCommon::jobCategory();
        $jobExperience = PCommon::jobExperience();
        return view('pages.dashboard.master.job.duplicate', compact('job', 'jobLocation', 'jobType', 'jobCategory', 'jobExperience'));
    }

    public function saveDuplicateJob(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required',
            'location' => 'required',
            'jobType' => 'required',
            'gajiStart' => 'required',
            'gajiEnd' => 'required',
            'showGaji' => 'required',
            'category' => 'required',
            'experience' => 'required',
            'startDate' => 'required',
            'endDate' => 'required',
            'description' => 'required',
            'responsibility' => 'required',
            'kualifikasi' => 'required',
            'benefit' => 'required',

        ], [
            'title.required' => 'Nama lowongan perlu diisi.',
            'location.required' => 'Lokasi pekerjaan perlu diisi.',
            'jobType.required' => 'Status Karyawan perlu dipilih.',
            'gajiStart.required' => 'Minimal gaji perlu diisi.',
            'gajiEnd.required' => 'Maksimal  gaji perlu diisi.',
            'showGaji.required' => 'Menampilkan upah pekerjaan perlu dipilih.',
            'category.required' => 'Kategori pekerjaan perlu dipilih.',
            'experience.required' => 'Minimal pengalaman pekerjaan perlu dipilih.',
            'startDate.required' => 'Tanggal awal lowongan perlu diisi.',
            'endDate.required' => 'Tanggal akhir lowongan perlu diisi.',
            'description.required' => 'Deskripsi pekerjaan perlu diisi.',
            'responsibility.required' => 'Responsibilitas pekerjaan perlu diisi.',
            'kualifikasi.required' => 'Kualifikasi pekerjaan perlu diisi.',
            'benefit.required' => 'Benefit pekerjaan perlu diisi.',
        ]);

        if ($validator->fails()) {
            Session::flash('error', 'Gagal memperbarui pekerjaan!');
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $status = ($request->action == 'A') ? 0 : 1;

        $job = MJob::create([
            'mj_title' => $request->title,
            'mj_location' => $request->location,
            'mj_type_job' => $request->jobType,
            'mj_gaji_start' => str_replace('.', '', $request->gajiStart),
            'mj_gaji_end' => str_replace('.', '', $request->gajiEnd),
            'mj_gaji_show' => $request->showGaji,
            'mj_category' => $request->category,
            'mj_experience' => $request->experience,
            'mj_start_date' => $request->startDate,
            'mj_end_date' => $request->endDate,
            'mj_description' => $request->description,
            'mj_responsibility' => $request->responsibility,
            'mj_kualifikasi' => $request->kualifikasi,
            'mj_benefits' => $request->benefit,
            'mj_status' => $status,
            'mj_userupde' => session('user_id'),
        ]);

        if ($job) {
            Session::flash('message', 'Berhasil menduplikasi pekerjaan!');
            return redirect()->route('job.list');
        } else {
            Session::flash('error', 'Gagal menduplicate pekerjaan coba lagi!');
            return redirect()->back()->withInput();
        }
    }

    public function deleteJob($id)
    {
        $job = MJob::find($id);
        if (!$job) {
            return redirect()->route('job.list')->with('error', 'Pekerjaan tidak ditemukan.');
        }

        $job->update([
            'mj_deleted_at' => now(),
        ]);

        Session::flash('message', 'Berhasil membuat pekerjaan!');
        return redirect()->route('job.list');
    }

    public function updateJobStatus(Request $request, $id)
    {
        $job = MJob::findOrFail($id);
        $status = $request->input('status');

        if (!in_array($status, [0, 1, 2, 3])) {
            Session::flash('error', 'Invalid status!');
            return redirect()->route('job.list');
        }

        $job->mj_status = $status;
        $job->save();

        Session::flash('message', 'Berhasil mengupdate status pekerjaan!');
        return redirect()->route('job.list');
    }
}
