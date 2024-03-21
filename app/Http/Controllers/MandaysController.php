<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\tbl_activityReport;
use App\Models\tbl_project_list;
use App\Models\tbl_engineers;
use App\Models\tbl_project_type_list;
use Illuminate\Support\Facades\DB; 




class MandaysController extends Controller
{


    public function index(Request $request)
    {
        $engName = $request->query('engName');
        $projectId = $request->query('projectId');

       
        // return view('tab-manday.index', ['engName' => $engName, 'projectId' => $projectId]);
        return view('tab-manday.index', compact('engName', 'projectId'));
    }

    public function getTotalMandays(Request $request)
    {
        $engineerNames = $request->input('engineers');
        $ProjId = $request->input('proj_id');

        $EngineerId = tbl_engineers::select('engr_id')
        ->where(function ($query) use ($engineerNames) {
            foreach ($engineerNames as $name) {
                $query->orWhere('engr_name', 'like', '%' . $name . '%');
            }
        })
        ->pluck('engr_id');
        
        // Convert $ProjId to an array if it's not already one
        if (!is_array($ProjId)) {
            $ProjId = [$ProjId];
        }

        $getTotalManday = tbl_activityReport::with('projectname', 'MandayEngr', 'MandaytimeFrom', 'MandaytimeTo')
            ->select(
                'ar_id',
                'ar_project',
                'ar_timeExited',
                'ar_timeReported'
            )
        
            ->when(!empty($engineerNames), function ($query) use ($engineerNames) {
                $query->whereHas('MandayEngr', function ($subquery) use ($engineerNames) {
                    $subquery->whereIn('engr_name', $engineerNames);
                });
            })

            ->when(!empty($ProjId), function ($query) use ($ProjId) {
                $query->whereIn('ar_project', $ProjId);
            })
            ->get();
           
    
        $totalMandaysAll = 0; 
        $engineerMandays = []; 

        foreach ($getTotalManday as $manday) {
            if (isset($manday->MandaytimeFrom) && isset($manday->MandaytimeTo)) {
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
        }
        
        // Create a new property to store the total mandays for all engineers
        $getTotalManday->totalMandaysAll = $totalMandaysAll;
        
        // Add a property to store the total mandays for each engineer
        $getTotalManday->engineerMandays = $engineerMandays;
        
        return view('tab-manday.index', compact('getTotalManday'));
        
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
