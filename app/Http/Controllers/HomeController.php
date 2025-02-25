<?php

namespace App\Http\Controllers;

use App\Models\MJob;
use App\Models\PCommon;
use App\Models\MUser;
use App\Models\TFiles;
use App\Models\TJobApply;
use App\Models\TLogEmail;
use App\Models\TUserDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class HomeController extends Controller
{
    public function index()
    {
        $categorys = PCommon::jobCategory();
        $jobTypes = PCommon::jobType();
        $experiences = PCommon::jobExperience();
        $jobs = MJob::getAllJobActive()->paginate(6);
        return view('pages.main.index', compact('categorys', 'jobTypes', 'experiences', 'jobs'));
    }

    public function list()
    {
        $categorys = PCommon::jobCategory();
        $jobTypes = PCommon::jobType();
        $experiences = PCommon::jobExperience();
        $jobs = MJob::getAllJobActive()->paginate(6);
        return view('pages.main.job.index', compact('categorys', 'jobTypes', 'experiences', 'jobs'));
    }

    public function detail($id)
    {
        $job = MJob::getJobById($id);

        if (!$job) {
            Session::flash('error', 'Pekerjaan tidak ditemukan.');
            return redirect()->route('job.list');
        }

        $userId = session('user_id');
        $userDetail = TUserDetail::where('tsd_user_id', $userId)->first();
        $hasApplied = TJobApply::where('tja_user_id', $userId)
        ->where('tja_job_id', $job->mj_id)
        ->exists();

        $companyData = PCommon::where('pc_fieldnm', 'COMPANYPROFILE')->get();
        $companyProfile = [];
        foreach ($companyData as $data) {
            $companyProfile[$data->pc_fieldcd] = $data->pc_descrip;
        }

        return view('pages.main.job.detail', compact('job', 'companyProfile', 'userDetail', 'hasApplied'));
    }

    public function jobApply($id)
    {
        $userId = session('user_id');
        $userDetail = TUserDetail::where('tsd_user_id', $userId)->first();

        if (!$userId) {
            Session::flash('error', 'Silakan login terlebih dahulu.');
            return redirect()->back();
        }

        if (!$userDetail) {
            Session::flash('error', 'Silakan lengkapi detail akun terlebih dahulu sebelum mendaftar.');
            return redirect()->back();
        }

        $job = MJob::getJobById($id);
        $jobApply = TJobApply::create([
            'tja_job_id' => $job->mj_id,
            'tja_user_id' => $userId,
            'tja_progress' => 0
        ]);

        if ($jobApply) {
            Session::flash('message', 'Successfully apply!');
            return redirect()->route('job.detail', $job->mj_id);
        } else {
            Session::flash('error', 'Failed to apply!');
            return redirect()->back();
        }
    }
}
