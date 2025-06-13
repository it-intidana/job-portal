<?php

namespace App\Http\Controllers;

use App\Models\MJob;
use App\Models\TJobApply;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class Candidate extends Controller
{
    public function listCandidate($id)
    {
        $job = MJob::getJobById($id);

        $screening = TJobApply::getAllCandidate($id, 1, 1);
        $interviewHC = TJobApply::getAllCandidate($id, 2, 1);
        $interviewUser = TJobApply::getAllCandidate($id, 3, 1);
        $offeringLetter = TJobApply::getAllCandidate($id, 4, 1);
        $rejectionCandidate = TJobApply::getAllCandidate($id, [1, 2, 3, 4], 0);

        return view('pages.dashboard.candidate.index', compact('job', 'screening', 'interviewHC', 'interviewUser', 'offeringLetter', 'rejectionCandidate'));
    }

    public function updateProgressCandidate(Request $request, $jobId, $userId)
    {
        $candidate = TJobApply::where('tja_job_id', $jobId)
            ->where('tja_user_id', $userId)
            ->first();

        if (!$candidate) {
            return redirect()->route('candidate.list', $jobId)->with('error', 'Kandidat tidak ditemukan.');
        }

        // Naikkan progress jika belum mencapai tahap akhir
        if ($candidate->tja_progress < 4) {
            $candidate->update([
                'tja_progress' => $candidate->tja_progress + 1,
                'tja_userupde' => session('user_id'),
            ]);

            Session::flash('message', 'Progress kandidat berhasil diperbarui!');
        } else {
            Session::flash('error', 'Kandidat sudah mencapai tahap akhir.');
        }

        return redirect()->route('candidate.list', $jobId);
    }

    public function rejectCandidate(Request $request, $jobId, $userId)
    {
        $candidate = TJobApply::where('tja_job_id', $jobId)
            ->where('tja_user_id', $userId)
            ->first();

        if (!$candidate) {
            return redirect()->route('candidate.list', $jobId)->with('error', 'Kandidat tidak ditemukan.');
        }

        $candidate->update([
            'tja_active' => 0,
            'tja_userupde' => session('user_id'),
        ]);

        Session::flash('message', 'Kandidat berhasil ditolak!');
        return redirect()->route('candidate.list', $jobId);
    }
}
