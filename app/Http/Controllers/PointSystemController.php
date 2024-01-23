<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PointSystemController extends Controller
{
    public function index()
    {
        return view('tab-point-system.merit-demerit');
    }

    public function createMeritDemerit()
    {
        return view('tab-point-system.create-merit-demerit');
    }
}
