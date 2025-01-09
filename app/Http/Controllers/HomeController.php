<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        return view('pages.main.index');
    }

    public function list()
    {
        return view('pages.main.job.index');
    }

    public function detail()
    {
        return view('pages.main.job.detail');
    }
}
