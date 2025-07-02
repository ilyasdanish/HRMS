<?php

namespace App\Http\Controllers;

use Auth;


class SettingsController extends Controller
{


    public function index()
    {
        return view('pages.settings.index');
    }

    public function templates()
    {
       return view('pages.settings.templates');
    }

    public function regions()
    {
        return view('pages.settings.index');
    }
}
