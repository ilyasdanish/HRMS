<?php

namespace App\Http\Controllers;

use Auth;


class ReportsController extends Controller
{


    public function index()
    {
        return view('pages.reports.index');
    }

    public function dailyPresent()
    {
       return view('pages.reports.index');
    }

    public function leave()
    {
        return view('pages.reports.index');
    }

    public function employee()
    {
        return view('pages.reports.index');
    }

    public function payroll()
    {
        return view('pages.reports.index');
    }
}
