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


            // $getEngProj = $this->getEngProj($project->stored_values);

            // $totalMandays = $getEngProj ? $getEngProj->sum('Mandays') : 0;

            // $project->getEngProj = $getEngProj;
            // $project->totalMandays = $totalMandays;


            // return $project;

             // Call the private function and store the result
        $project->engProjData = $this->getEngProj($project->stored_values);

          // Extract unique Eng_mandays per engineer
          $uniqueEngMandays = $project->engProjData->unique('engr_name')->pluck('Eng_mandays');

          $project->uniqueEngMandays = $uniqueEngMandays;
  

        // Calculate total mandays
        $totalMandays = $project->engProjData ? $project->engProjData->sum('Mandays') : 0;

        $project->totalMandays = $totalMandays;

        return $project;

        });
        return view('tab-report.index', compact('projects'));
    }

    private function getEngProj($storedValues)
    {
        // Extract 'engName' and 'projId' values from the collection
        $engNames = $storedValues->pluck('engName')->toArray();
        $projIds = $storedValues->pluck('projId')->toArray();

        // Check if either $projIds or $engNames is not empty
        if (!empty($projIds) && !empty($engNames)) {
            $getEngProj = tbl_activityReport::select(
                'tbl_activityReport.ar_project',
                'tbl_activityReport.ar_timeExited',
                'tbl_activityReport.ar_timeReported',
                'tbl_engineers.engr_name',
                DB::raw('(t4.key_timestamp - t3.key_timestamp) / 8 AS Mandays'),
                DB::raw('SUM((t4.key_timestamp - t3.key_timestamp) / 8) OVER (PARTITION BY tbl_activityReport.ar_project, tbl_engineers.engr_name) AS Eng_mandays')
            )
            ->leftJoin('tbl_engineers', 'tbl_activityReport.ar_id', '=', 'tbl_engineers.engr_ar_id')
            ->leftJoin('tbl_time_list as t3', 'tbl_activityReport.ar_timeReported', '=', 't3.key_id')
            ->leftJoin('tbl_time_list as t4', 'tbl_activityReport.ar_timeExited', '=', 't4.key_id')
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
