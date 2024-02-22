<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ExperienceCenterController extends Controller
{
    public function dashboard()
    {
        return view('tab-experience-center.experience-center');
    }
}
