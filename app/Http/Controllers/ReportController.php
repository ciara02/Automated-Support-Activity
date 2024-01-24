<?php

namespace App\Http\Controllers;
use App\Models\tbl_project_list;

use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        $projects = tbl_project_list::select('proj_code','proj_name','created_date')->get();
        return view('tab-report.index', compact('projects'));

        // return view('Report_Analysis');
    }
}
