<?php

namespace App\Http\Controllers;

use App\Models\PCommon;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        return view('pages.main.index');
    }

    public function list()
    {
        $experiences = PCommon::where('pc_fieldnm', 'EXPERIENCE')->get();
        return view('pages.main.job.index', compact('experiences'));
    }

    public function detail()
    {
        $companyData = PCommon::where('pc_fieldnm', 'COMPANYPROFILE')->get();
        $companyProfile = [];
        foreach ($companyData as $data) {
            $companyProfile[$data->pc_fieldcd] = $data->pc_descrip;
        }

        return view('pages.main.job.detail', compact('companyProfile'));
    }
}
