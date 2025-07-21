<?php

namespace App\Http\Controllers;

use Auth;


class IndexController extends Controller
{


    public function index()
    {
        if (auth()) {
            return redirect()->route('dashboard.home');
        }


       return view('welcome');
    }
}
