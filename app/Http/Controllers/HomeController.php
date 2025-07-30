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
        $popularCategories = MJob::select(
            'cat.pc_descrip as category_name',
            'm_job.mj_category',
            MJob::raw('COUNT(m_job.mj_id) as job_count')
        )
            ->leftJoin('p_common as cat', 'cat.pc_fieldcd', '=', 'm_job.mj_category')
            ->whereNull('m_job.mj_deleted_at')
            ->where('m_job.mj_status', 1)
            ->groupBy('m_job.mj_category', 'cat.pc_descrip')
            ->orderByDesc('job_count')
            ->take(4)
            ->get();

        return view('pages.main.index', compact('popularCategories', 'jobTypes', 'experiences', 'jobs'));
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
            'tja_progress' => 1
        ]);

        if ($jobApply) {
            Session::flash('message', 'Successfully apply!');
            return redirect()->route('job.detail', $job->mj_id);
        } else {
            Session::flash('error', 'Failed to apply!');
            return redirect()->back();
        }
    }

    public function filterJobs(Request $request)
    {
        $categorys = PCommon::jobCategory();
        $jobTypes = PCommon::jobType();
        $experiences = PCommon::jobExperience();

        $query = MJob::getAllJobActive();

        if ($request->has('keyword') && !empty($request->keyword)) {
            $query->where('mj_title', 'like', '%' . $request->keyword . '%')
                ->orWhere('mj_description', 'like', '%' . $request->keyword . '%');
        }

        if ($request->has('category') && !empty($request->category)) {
            $query->where('mj_category', $request->category);
        }

        if ($request->has('job_type') && !empty($request->job_type)) {
            $query->whereIn('mj_type_job', $request->job_type);
        }

        if ($request->has('experience') && !empty($request->experience)) {
            $query->where('mj_experience', $request->experience);
        }

        $jobs = $query->paginate(6);

        return view('pages.main.job.index', compact('categorys', 'jobTypes', 'experiences', 'jobs'));
    }
}
