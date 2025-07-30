<?php

namespace App\Http\Controllers;

use App\Models\MJob;
use App\Models\TJobApply;
use App\Exports\CandidateExport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class Report extends Controller
{
    public function listJobReport()
    {
        $job = MJob::getAllJobReport();
        foreach ($job as $j) {
            $j->candidate_count = TJobApply::where('tja_job_id', $j->mj_id)->where('tja_active', 1)->count();
        }
        return view('pages.dashboard.report.index', compact('job'));
    }

    public function listCandidateReport($id)
    {
        $job = MJob::getJobById($id);

        $screening = TJobApply::getAllCandidateReport($id, 1);
        $interviewHC = TJobApply::getAllCandidateReport($id, 2);
        $interviewUser = TJobApply::getAllCandidateReport($id, 3);
        $offeringLetter = TJobApply::getAllCandidateReport($id, 4);

        return view('pages.dashboard.report.candidate_index', compact('job', 'screening', 'interviewHC', 'interviewUser', 'offeringLetter'));
    }

    public function export(Request $request, $type)
    {
        $jobId = $request->input('job_id');
        $job = MJob::getJobById($jobId);
        $jobName = $job->mj_title;
        $date = date('Y_m_d');

        switch ($type) {
            case 'screening':
                $candidates = TJobApply::getAllCandidateReport($jobId, 1);
                break;
            case 'interview-hc':
                $candidates = TJobApply::getAllCandidateReport($jobId, 2);
                break;
            case 'interview-user':
                $candidates = TJobApply::getAllCandidateReport($jobId, 3);
                break;
            case 'offering-letter':
                $candidates = TJobApply::getAllCandidateReport($jobId, 4);
                break;
            default:
                return redirect()->back()->with('error', 'Invalid type!');
        }

        $fileName = "{$jobName}_{$type}_candidates_{$date}.xlsx";
        return Excel::download(new CandidateExport($candidates), $fileName);
    }
}
