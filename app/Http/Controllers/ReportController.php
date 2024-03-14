<?php

namespace App\Http\Controllers;

use App\Models\tbl_project_list;
use App\Models\tbl_activityReport;
use App\Models\tbl_engineers;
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
        $projects = $projects->map(function ($project) {
            $status = optional($project->project_signoff)->status ?? null;
            $project->signoff = $this->convertStatusToWord($status);

            //-------------------------------------------------------------------------------

            // Store eng_name in the project object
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

    public function ProjName(Request $request)
    {
        $projName = $request->projName;

        $getEngrNames = tbl_project_list::with('getProjMember')

            ->where('proj_name', 'like', '%' . ($projName) . '%')
            ->get();

        $resultArray = [];

        foreach ($getEngrNames as $project) {
            $projectData = [
                'proj_name' => $project->proj_name,
                'eng_names' => $project->getProjMember->pluck('eng_name'),
                'project_ids' => $project->getProjMember->pluck('project_id')
            ];

            $resultArray[] = $projectData;
        }
        return response()->json($resultArray);
    }

    public function DigiKnowPerEngr(Request $request)
    {

        $startDate = $request->input('startDate');
        $endDate = $request->input('endDate');
        $projectCategory = $request->input('projectCategory');

        if ($projectCategory == 'DigiKnow Per Product Line' || $projectCategory == 'DigiKnow Per Engineer') {

            $DigiknowEngr = tbl_activityReport::join('tbl_engineers', 'tbl_activityReport.ar_id', '=', 'tbl_engineers.engr_ar_id')
                ->join('tbl_report_list', 'tbl_activityReport.ar_report', '=', 'tbl_report_list.report_id')
                ->join('tbl_productLine', 'tbl_activityReport.ar_id', '=', 'tbl_productLine.ar_id')
                ->join('tbl_activityType_list', 'tbl_activityReport.ar_activityType', '=', 'tbl_activityType_list.type_id')
                ->join('tbl_status_list', 'tbl_activityReport.ar_status', '=', 'tbl_status_list.status_id')
                ->join('tbl_project_list', 'tbl_activityReport.ar_project', '=', 'tbl_project_list.id')
                ->select(
                    'engr_name',
                    'ar_activityDate',
                    'ProductLine',
                    'ar_activity',
                    'report_name',
                    'type_name',
                    'ar_resellers',
                    'ar_endUser',
                    'status_name',
                    'ar_venue',
                    'ar_status',
                    'ar_timeReported',
                    'ar_timeExited',

                )
                ->where('ar_activityType', 43);

            // Apply date range condition if both start date and end date are provided
            if (!empty($startDate) && !empty($endDate)) {
                $DigiknowEngr = $DigiknowEngr->whereBetween('ar_activityDate', [$startDate, $endDate]);
            }
        } elseif ($projectCategory == 'Ongoing Projects') {
            $DigiknowEngr = tbl_project_list::select(
                'proj_name',
                'proj_startDate',
                'proj_endDate',
                'proj_amount',
                'status',
                'approved_date',
                'reseller',
                'endUser'
            )
                ->where('status', 'On Going');

            if (!empty($startDate) && !empty($endDate)) {
                $DigiknowEngr = $DigiknowEngr->whereBetween('proj_endDate', [$startDate, $endDate]);
            }
        } elseif ($projectCategory == 'Project Progress Report') {
            $DigiknowEngr = tbl_activityReport::leftjoin('tbl_project_list', 'tbl_activityReport.ar_project', '=', 'tbl_project_list.id')
                ->leftjoin('tbl_status_list', 'tbl_activityReport.ar_status', '=', 'tbl_status_list.status_id')
                ->leftjoin('tbl_time_list as reported_time', 'tbl_activityReport.ar_timeReported', '=', 'reported_time.key_id')
                ->leftjoin('tbl_time_list as exited_time', 'tbl_activityReport.ar_timeExited', '=', 'exited_time.key_id')
                ->leftjoin('tbl_report_list', 'tbl_activityReport.ar_report', '=', 'tbl_report_list.report_id')
                ->leftjoin('tbl_activityType_list', 'tbl_activityReport.ar_activityType', '=', 'tbl_activityType_list.type_id')
                ->select(
                    'proj_name',
                    'ar_activityDate',
                    'ar_status',
                    'ar_project',
                    'status_name',
                    'ar_activity',
                    'reported_time.key_time as reported_key_time',
                    'exited_time.key_time as exited_key_time',
                    'report_name',
                    'type_name',
                    'ar_productLine',
                    'ar_resellers',
                    'ar_endUser',
                    'ar_venue'
                )
                ->orderByRaw('YEAR(ar_activityDate) DESC')
                ->orderByRaw('MONTH(ar_activityDate) DESC')
                ->orderByRaw('DAY(ar_activityDate) DESC');

            if (!empty($startDate) && !empty($endDate)) {
                $DigiknowEngr = $DigiknowEngr->whereBetween('ar_activityDate', [$startDate, $endDate]);
            }
        }

        //     elseif ($projectCategory == 'Solution Center') {
        //         $DigiknowEngr = tbl_activityReport::
        //         leftjoin('tbl_productLine', 'tbl_activityReport.ar_id', '=', 'tbl_productLine.ar_id')
        //         ->leftjoin('tbl_engineers', 'tbl_activityReport.ar_id', '=', 'tbl_engineers.engr_ar_id')
        //         ->select(
        //             'ar_activityDate',
        //             'ProductLine',
        //             'engr_name'
        //         )
        //         ->orderByRaw('ar_activityDate DESC')
        //         ->WHERE('ar_program', 2)
        //         ->groupBy('ar_activityDate', 'ProductLine', 'engr_name');
        //     }

        //     // Execute the query
        //     $DigiknowEngr = $DigiknowEngr->get();

        //     return response()->json($DigiknowEngr);
        // }

        elseif ($projectCategory == 'Solution Center') {
            $DigiknowEngr = tbl_activityReport::leftjoin('tbl_productLine', 'tbl_activityReport.ar_id', '=', 'tbl_productLine.ar_id')
                ->leftjoin('tbl_engineers', 'tbl_activityReport.ar_id', '=', 'tbl_engineers.engr_ar_id')
                ->leftjoin('tbl_report_list', 'tbl_activityReport.ar_report', '=', 'tbl_report_list.report_id')
                ->leftjoin('tbl_activityType_list', 'tbl_activityReport.ar_activityType', '=', 'tbl_activityType_list.type_id')

                ->select(
                    'ar_activityDate',
                    'ProductLine',
                    'engr_name',
                    'ar_activity',
                    'report_name',
                    'type_name',
                    'ar_resellers',
                    'ar_endUser'
                )
                ->orderByRaw('ar_activityDate DESC')
                ->where('ar_program', 2)
                ->distinct()
                ->get();

            // Group the results by activity date and concatenate 
            $activities = $DigiknowEngr->groupBy('ar_activityDate')->map(function ($group) {
                $productLines = $group->pluck('ProductLine')->implode(', ');
                $engineerNames = $group->pluck('engr_name')->implode(',');
                $Activity = $group->pluck('ar_activity')->implode(',');
                $Category = $group->pluck('report_name')->implode(',');
                $ActivityType = $group->pluck('type_name')->implode(',');
                $Reseller = $group->pluck('ar_resellers')->implode(',');
                $EndUser = $group->pluck('ar_endUser')->implode(',');

                return [
                    'ar_activityDate' => $group[0]->ar_activityDate,
                    'ProductLine' => $productLines,
                    'engr_name' => $engineerNames,
                    'ar_activity' => $Activity,
                    'report_name' => $Category,
                    'type_name' => $ActivityType,
                    'ar_resellers' => $Reseller,
                    'ar_endUser' => $EndUser,
                ];
            });

            // If you want to convert it back to an array
            $activities = $activities->values()->toArray();

            return response()->json($activities);
        }
    }
}
