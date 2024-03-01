<?php

namespace App\Http\Controllers;

use App\Models\tbl_project_list;
use App\Models\tbl_activityReport;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class ReportController extends Controller
{

    public function index()
    {

        $projects = tbl_project_list::with('businessUnit', 'financial_status', 'project_signoff', 'doer_engineers')
        ->select(
            'proj_code',
            'proj_name',
            'created_date',
            'business_unit_id',
            'product_line',
            'service_category',
            'original_receipt',
            'inv',
            'mbs',
            'po_number',
            'so_number',
            'ft_number',
            'proj_startDate',
            'proj_endDate',
            'proj_amount',
            'status',
            'reseller',
            'endUser',
            'manday',
            'id',
            'special_instruction'
        )
        ->get();

    //-------------------------------------------------------------------------------
    $projects = $projects->map(function ($project){
        $status = optional($project->project_signoff)->status ?? null;
        $project->signoff = $this->convertStatusToWord($status);

        //-------------------------------------------------------------------------------

        // Store eng_name and project_id in the project object
        $doerEngineers = $project->doer_engineers ?? collect([]);
        $project->stored_values = $doerEngineers->map(function ($engineer) {
            return [
                'engName' => $engineer->eng_name,
            ];
        });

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


    // public function ProjName(Request $request)
    // {
    //     $projName = $request->projName;

    //     $getEngrName = tbl_project_list::with('getProjMember')
    //     ->where('proj_name', '=', trim($projName))
    //     ->first();

    //      return response()->json($getEngrName);

    // }

    public function ProjName(Request $request)
{
    $projName = $request->projName;

    $getEngrNames = tbl_project_list::with('getProjMember')
        ->where('proj_name', '=', trim($projName))
        ->get();

    $resultArray = [];

    foreach ($getEngrNames as $project) {
        $projectData = [
            'proj_name' => $project->proj_name,
            'eng_names' => $project->getProjMember->pluck('eng_name')
        ];

        $resultArray[] = $projectData;
    }

    return response()->json($resultArray);
}

}
