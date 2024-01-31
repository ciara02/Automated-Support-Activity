<?php

namespace App\Http\Controllers;
use App\Models\tbl_project_list;

use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
     
        $projects = tbl_project_list::with('businessUnit','financial_status','project_signoff','doer_engineers')
        ->select('proj_code', 'proj_name', 'created_date', 'business_unit_id', 
        'product_line','service_category','original_receipt','inv','mbs','po_number',
        'so_number','ft_number','proj_startDate','proj_endDate','proj_amount','status',
        'reseller','endUser','manday','id','special_instruction')
        ->get();

         // Convert Project Sign Off "Status" into strings
        $projects = $projects->map(function ($project) {
        $status = optional($project->project_signoff)->status ?? null;
        $project->signoff = $this->convertStatusToWord($status);
        return $project;
         });

        return view('tab-report.index', compact('projects'));
    }

    private function convertStatusToWord($status)
    {
        switch ($status) {
            case 1:
                return 'Draft';
            case 2:
                return 'For Approval';
            case 3:
                return 'Approved';
            case 4:
                return 'Disapproved';
            default:
                return 'Unknown Status';
        }
    }


  


}
