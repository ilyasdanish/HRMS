<?php

namespace App\Http\Controllers;

use Auth;


class IndexController extends Controller
{


    public function index()
    {
       return view('welcome');
    }
}
