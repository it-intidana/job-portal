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

    public function getCandidateDetail($id)
    {
        $candidate = TJobApply::getCandidateById($id);
        return view('pages.dashboard.candidate.component.detail', compact('candidate'));
    }

    public function apiProgressCandidate(Request $request)
    {
        $validated = $request->validate([
            'job_id' => 'required|integer',
            'user_id' => 'required|integer'
        ]);

        $candidate = TJobApply::where('tja_job_id', $validated['job_id'])
            ->where('tja_user_id', $validated['user_id'])
            ->first();

        if (!$candidate) {
            return response()->json([
                'success' => false,
                'message' => 'Kandidat tidak ditemukan'
            ], 404);
        }

        try {
            if ($candidate->tja_progress < 4) {
                $candidate->update([
                    'tja_progress' => $candidate->tja_progress + 1,
                    'tja_userupde' => auth()->id(),
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Progress kandidat berhasil diperbarui!'
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Kandidat sudah mencapai tahap akhir'
            ], 400);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function apiRejectCandidate(Request $request)
    {
        $validated = $request->validate([
            'job_id' => 'required|integer',
            'user_id' => 'required|integer'
        ]);

        $candidate = TJobApply::where('tja_job_id', $validated['job_id'])
            ->where('tja_user_id', $validated['user_id'])
            ->first();

        if (!$candidate) {
            return response()->json([
                'success' => false,
                'message' => 'Kandidat tidak ditemukan'
            ], 404);
        }

        try {
            $candidate->update([
                'tja_active' => 0,
                'tja_userupde' => auth()->id(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Kandidat berhasil ditolak!'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }
}
