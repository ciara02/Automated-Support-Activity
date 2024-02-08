<?php

namespace App\Http\Controllers;

use App\Models\tbl_project_list;
use App\Models\tbl_activityReport;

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

        // Convert Project Sign Off "Status" into strings
        $projects = $projects->map(function ($project) use (&$getEngProj) {
            $status = optional($project->project_signoff)->status ?? null;
            $project->signoff = $this->convertStatusToWord($status);

        //-------------------------------------------------------------------------------

            // Store eng_name and project_id in the project object
            $doerEngineers = $project->doer_engineers ?? collect([]);
            $project->stored_values = $doerEngineers->map(function ($engineer) {
                return [
                    'engName' => $engineer->eng_name,
                    'projId' => $engineer->project_id,
                ];
            });

            // The extraction should be handled within getEngProj
            $getEngProj = $this->getEngProj($project->stored_values);

            // Add the result to the project object
            $project->getEngProj = $getEngProj;

            return $project;
        });

        // dd($projects, $getEngProj);

        return view('tab-report.index', compact('projects'));
    }

    private function getEngProj($storedValues)
{
    // Extract 'engName' and 'projId' values from the collection
    $engNames = $storedValues->pluck('engName')->toArray();
    $projIds = $storedValues->pluck('projId')->toArray();

    // Check if either $projIds or $engNames is not empty
    if (!empty($projIds) && !empty($engNames)) {
        // Query using the extracted values
        $getEngProj = tbl_activityReport::select('tbl_activityReport.ar_project', 'tbl_activityReport.ar_timeExited', 'tbl_activityReport.ar_timeReported', 'tbl_engineers.engr_name')
            ->leftJoin('tbl_engineers', 'tbl_activityReport.ar_id', '=', 'tbl_engineers.engr_ar_id')
            ->whereIn('tbl_activityReport.ar_project', $projIds)
            ->whereIn('tbl_engineers.engr_name', $engNames)
            ->orderBy('tbl_activityReport.ar_id', 'ASC')
            ->get();

        // Check if there are matching records
        if ($getEngProj->isNotEmpty()) {
            return $getEngProj;
        }
    }
    return collect();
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
