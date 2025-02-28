<?php

namespace App\Http\Controllers;

use App\Models\MJob;
use App\Models\PCommon;
use App\Models\MUser;
use App\Models\TFiles;
use App\Models\TImages;
use App\Models\TJobApply;
use App\Models\TUserDetail;

class Candidate extends Controller
{
    public function listCandidate($id)
    {
        $job = MJob::getJobById($id);

        $screening = TJobApply::getAllCandidate($id, 1);
        $interviewHC = TJobApply::getAllCandidate($id, 2);
        $interviewUser = TJobApply::getAllCandidate($id, 3);
        $offeringLetter = TJobApply::getAllCandidate($id, 4);

        return view('pages.dashboard.candidate.index', compact('job', 'screening', 'interviewHC', 'interviewUser', 'offeringLetter'));
    }
}
