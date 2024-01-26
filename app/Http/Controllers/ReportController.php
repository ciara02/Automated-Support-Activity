<?php

namespace App\Http\Controllers;
use App\Models\tbl_project_list;

use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        $projects = tbl_project_list::with('businessUnit','financial_status')
        ->select('proj_code', 'proj_name', 'created_date', 'business_unit_id', 
        'product_line','service_category','original_receipt','inv','mbs','po_number',
        'so_number','ft_number','proj_startDate','proj_endDate','proj_amount','status',
        'reseller','endUser','manday','id','special_instruction')
        ->get();

        return view('tab-report.index', compact('projects'));

    }
}
