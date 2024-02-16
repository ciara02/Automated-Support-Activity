<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\tbl_activityReport;

class MandaysController extends Controller
{
    

    public function index(){
           // Retrieve total mandays data
            $totalMandays = $this->getTotalMandays();  

            return view('tab-manday.index', compact('totalMandays'));
    }

    public function getTotalMandays()
    {
        $getTotalManday = tbl_activityReport::with('projectname','MandayEngr', 'MandaytimeFrom', 'MandaytimeTo')
            ->select(
                'ar_id',
                'ar_project',
                'ar_timeExited',
                'ar_timeReported'
            )
            ->whereHas('MandayEngr', function ($query) {
                $query->whereIn('engr_name', ['Den Mercado', 'Bryan Bajal']);
            })
            ->whereIn('ar_project', [272])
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
}
