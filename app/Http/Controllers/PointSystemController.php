<?php

namespace App\Http\Controllers;
use App\Models\tbl_pointSystem;

use Illuminate\Http\Request;

class PointSystemController extends Controller
{
    public function index()
    {
        $records = tbl_pointSystem::all();
        // return view('tab-point-system.merit-demerit');
       
        return view('tab-point-system.merit-demerit' , compact('records'));

    }

    public function createMeritDemerit()
    {
        return view('tab-point-system.create-merit-demerit');
    }

    public function editMeritDemerit()
    {
        return view('tab-point-system.edit-merit-demerit');
    }
}
