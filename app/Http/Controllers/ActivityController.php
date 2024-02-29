<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\tbl_engineers;
use App\Models\tbl_project_type_list;
use App\Models\tbl_time_list;
use App\Models\tbl_activityAcceptance;
use App\Models\tbl_activityReport;
use Illuminate\Database\QueryException;


class ActivityController extends Controller
{
    public function index()
    {
        return view('tab-activity.index');
    }

    public function generateASAnumber()
    {
        // Get current date
        $currentDate = now();
        $formattedDate = $currentDate->format('Ymd');

        // Generate random 5-digit number
        $randomNumber = str_pad(mt_rand(1, 99999), 6, '0', STR_PAD_LEFT);

        // Combine date and random number to create the ASA number
        $asaNumber = $formattedDate . '-' . $randomNumber;
        return $asaNumber;
    }

    public function createActivity()
    {
        $asaNumber = $this->generateASAnumber();
        return view('tab-activity.create', compact('asaNumber'));
    }

    public function backtohomepage()
    {
        return view('tab-activity.index');
    }

    public function search(Request $request)
    {

        $dateFrom = $request->input('StartDate');
        $dateTo = $request->input('EndDate');
        $engineers = $request->input('engineers');

        $act_report = tbl_activityReport::with('act_reportEngr', 'timeFrom', 'timeTo', 'category', 'activitytype', 'prod_line', 'statustype')
            ->select(
                'ar_id',
                'ar_activityType',
                'ar_report',
                'ar_activityDate',
                'ar_refNo',
                'ar_resellers',
                'ar_activity',
                'ar_endUser',
                'ar_venue',
            );

        if (!empty($engineers)) {
            $act_report = $act_report
                ->whereHas('act_reportEngr', function ($query)  use ($engineers) {
                    $query->whereIn('engr_name', $engineers);
                });
        }

        if (!empty($dateFrom) && !empty($dateTo)) {
            $act_report = $act_report->whereBetween('ar_activityDate', [$dateFrom, $dateTo]);
        }

        $act_report = $act_report->get();

        return view('tab-activity.index', compact('act_report'));
    }

    public function getProjectName(Request $request)
    {
        $projectType = $request->input('projectType');

        // Fetch project data based on the project type and join tables
        $projectData = tbl_project_type_list::select('tbl_project_type_list.id', 'tbl_project_list.proj_name')
            ->join('tbl_project_list', 'tbl_project_type_list.id', '=', 'tbl_project_list.proj_type_id')
            ->where('tbl_project_type_list.name', $projectType)
            ->where('tbl_project_list.status', 'On Going')
            ->orderBy('tbl_project_list.proj_name', 'ASC')   // Added ORDER BY clause for proj_name
            ->orderBy('tbl_project_list.status', 'ASC')      // Added ORDER BY clause for status
            ->get();

        // Check if the projectData is not empty
        if ($projectData->isNotEmpty()) {
            return response()->json($projectData);
        } else {
            return response()->json(['error' => 'Project not found'], 404);
        }
    }

    public function getEngineers(Request $request)
    {
        $term = $request->input('term'); // Get the search term from the request

        $engineers = tbl_engineers::where('engr_name', 'like', "%$term%")
            ->distinct()
            ->orderBy('engr_name')
            ->pluck('engr_name');

        return response()->json(['data' => $engineers]);
    }

    public function getTime(Request $request)
    {
        $term = $request->input('term');

        $get_time = tbl_time_list::where('key_time', 'like', "%$term%")
            ->orderBy('key_id')
            ->pluck('key_time');

        return response()->json(['data' => $get_time]);
    }

    public function getProductline(Request $request)
    {
        $term = $request->input('term');

        $get_time = tbl_time_list::where('key_time', 'like', "%$term%")
            ->orderBy('key_id')
            ->pluck('key_time');

        return response()->json(['data' => $get_time]);
    }

    public function print($engineername)
    {
        if ($engineername) {
            $user_list = tbl_engineers::when($engineername, function ($query) use ($engineername) {
                $query->where('engr_name', 'like', '%' . $engineername . '%');
            })
                ->with(['engr.timeFrom', 'engr.timeTo', 'engr.category', 'engr.activitytype', 'engr.prod_line', 'engr.statustype'])
                ->get();

            return view('tab-activity.print', compact('user_list'));
        } else {
            // If $engineername is not provided, handle it accordingly
            return redirect()->back()->with('error', 'Engineer name not provided.');
        }
    }

    //------------------------------ ACTIVITY COMPLETION ACCEPTANCE -------------------------------------

    public function ActCompletionAcceptanceIndex()
    {

        return view('tab-activity.act-completion-accept');
    }

    public function getSearch(Request $request)
    {
        $dateFrom = $request->input('StartDate');
        $dateTo = $request->input('EndDate');
        $engineers = $request->input('engineers');

        $reports = tbl_activityReport::with(
            'ActCompletionEngr',
            'ActCompletioncategory',
            'ActCompletionActivityType',
            'ActCompletionproductLines',
            'ActCompletionStatus',
            'ActCompletionProjectList',
            'ActCompletionStatus.Approval'
        )
            ->select(
                'ar_id',
                'ar_project',
                'ar_activityType',
                'ar_report',
                'ar_activityDate',
                'ar_activityDone',
                'ar_refNo',
                'ar_resellers',
                'ar_activity',
                'ar_endUser',
            );

        if (!empty($engineers)) {
            $reports = $reports
                ->whereHas('ActCompletionEngr', function ($query)  use ($engineers) {
                    $query->whereIn('engr_name', $engineers);
                })
                ->whereHas('ActCompletionStatus');
        }

        if (!empty($dateFrom) && !empty($dateTo)) {
            $reports = $reports->whereBetween('ar_activityDate', [$dateFrom, $dateTo]);
        }

        $reports = $reports->whereHas('ActCompletionStatus', function ($query) {
            $query->whereNotNull('aa_activity_report');
        });

        $reports = $reports->get();

        foreach ($reports as $report) {
            $report->ActCompletionStatus->aa_status = $this->convertStatusToString($report->ActCompletionStatus->aa_status);
        }

        return view('tab-activity.act-completion-accept', compact('reports'));
    }

    private function convertStatusToString($statusCode)
    {

        switch ($statusCode) {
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




    public function getRefNumber(Request $request)
    {
        // $refNumber = $request->refNumber;

        // $getAr_Id = tbl_activityReport::with("ActivityAcceptance.Approver")
        // ->select('ar_id')
        //     ->where('ar_refNo', '=', $refNumber)
        //     ->first();

        //     echo $getAr_Id;

        $refNumber = $request->refNumber;

        $getAr_Id = tbl_activityReport::with('ActivityAcceptance.Approver')
            ->where('ar_refNo', '=', $refNumber)
            ->first();
    
        return response()->json($getAr_Id);

    }
}
