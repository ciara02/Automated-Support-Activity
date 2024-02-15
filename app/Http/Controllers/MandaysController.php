<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\tbl_activityReport;
use App\Models\tbl_project_list;
use App\Models\tbl_engineers;
use App\Models\tbl_project_type_list;


class MandaysController extends Controller
{


    public function index()
    {
        // Retrieve total mandays data
        $totalMandays = $this->getTotalMandays();

        return view('tab-manday.index', compact('totalMandays'));
    }

    public function getTotalMandays()
    {
        $projectName = 'HPE Pointnext Simplivity Deployment for Prudential Guarantee';
        $projectId = tbl_project_list::where('proj_name', 'like', '%' . $projectName . '%')->pluck('id')->first();

        $getTotalManday = tbl_activityReport::with('projectname', 'MandayEngr', 'MandaytimeFrom', 'MandaytimeTo')
            ->select(
                'ar_id',
                'ar_project',
                'ar_timeExited',
                'ar_timeReported'
            )
            ->whereHas('MandayEngr', function ($query) {
                $query->whereIn('engr_name', ['Den Mercado', 'Bryan Bajal']);
            })
            ->whereIn('ar_project', [$projectId])
            ->get();

        $totalMandaysAll = 0; // Total mandays for all engineers
        $engineerMandays = []; // Total mandays for each engineer

        foreach ($getTotalManday as $manday) {
            $MandaytimeFrom = $manday->MandaytimeFrom->key_timestamp;
            $MandaytimeTo = $manday->MandaytimeTo->key_timestamp;

            $MandaytimeFrom = strval($MandaytimeFrom);
            $MandaytimeTo = strval($MandaytimeTo);

            $durationInHours = (strtotime($MandaytimeTo) - strtotime($MandaytimeFrom)) / (60 * 60);

            // Calculate the duration in days
            $manday->durationInDays = $durationInHours / 8;

            // Add durationInDays to respective engineer's mandays
            $engineerName = $manday->MandayEngr->engr_name;
            if (!isset($engineerMandays[$engineerName])) {
                $engineerMandays[$engineerName] = 0;
            }
            $engineerMandays[$engineerName] += $manday->durationInDays;

            // Add durationInDays to total mandays for all engineers
            $totalMandaysAll += $manday->durationInDays;
        }

        // Create a new property to store the total mandays for all engineers
        $getTotalManday->totalMandaysAll = $totalMandaysAll;

        // Add a property to store the total mandays for each engineer
        $getTotalManday->engineerMandays = $engineerMandays;

        return $getTotalManday;
    }


    public function GetEngineers(Request $request)
    {
        $term = $request->input('term'); // Get the search term from the request

        $engineers = tbl_engineers::where('engr_name', 'like', "%$term%")
            ->distinct()
            ->orderBy('engr_name')
            ->pluck('engr_name');

        return response()->json(['data' => $engineers]);
    }

    public function GetProjName(Request $request)
    {
        $term = $request->input('term');

        $GetprojName = tbl_project_list::where('proj_name', 'like', "%$term%")
            ->distinct()
            ->orderBy('proj_name')
            ->pluck('proj_name');

        return response()->json(['data' => $GetprojName]);
    }
}
