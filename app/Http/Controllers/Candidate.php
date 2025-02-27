<?php

namespace App\Http\Controllers;

use App\Models\PCommon;
use App\Models\MUser;
use App\Models\TFiles;
use App\Models\TImages;
use App\Models\TJobApply;
use App\Models\TUserDetail;

class Candidate extends Controller
{
    public function listCandidate()
    {
        $kandidat = TJobApply::getAllCandidate();

        return view('pages.dashboard.candidate.index', compact('kandidat'));
    }
}
