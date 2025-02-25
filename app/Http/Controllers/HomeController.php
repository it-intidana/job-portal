<?php

namespace App\Http\Controllers;

use App\Models\MJob;
use App\Models\PCommon;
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
        return view('pages.main.index', compact('categorys', 'jobTypes',  'experiences', 'jobs'));
    }

    public function list()
    {
        $categorys = PCommon::jobCategory();
        $jobTypes = PCommon::jobType();
        $experiences = PCommon::jobExperience();
        $jobs = MJob::getAllJobActive()->paginate(6);
        return view('pages.main.job.index', compact('categorys', 'jobTypes',  'experiences', 'jobs'));
    }

    public function detail($id)
    {
        $job = MJob::getJobById($id);

        if (!$job) {
            Session::flash('error', 'Pekerjaan tidak ditemukan.');
            return redirect()->route('job.list');
        }

        $companyData = PCommon::where('pc_fieldnm', 'COMPANYPROFILE')->get();
        $companyProfile = [];
        foreach ($companyData as $data) {
            $companyProfile[$data->pc_fieldcd] = $data->pc_descrip;
        }

        return view('pages.main.job.detail', compact('job', 'companyProfile'));
    }
}
