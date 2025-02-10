<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\MJob;
use App\Models\PCommon;
use Illuminate\Http\Request;

class Mjobs extends Controller
{
    public function listJob()
    {        
        return view('pages.dashboard.job.index');
    }

    public function createJob()
    {        
        return view('pages.dashboard.job.create');
    }
}
