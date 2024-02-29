<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\tbl_activityReport;

class ExperienceCenterController extends Controller
{
    public function dashboard()
    {
        $experience = tbl_activityReport::select(
            'ar_activityDate',
            'engr_name',
            'ar_refNo',
            'program_name',
            'ar_program',
            'ar_resellers',
            'ProductLine',
            'ar_activity',
            'status_name',
            'ar_report',
            'ar_requester',
            'ar_timeReported',
            'ar_status',
            'ar_project'

        )
            ->leftJoin('tbl_engineers', 'tbl_activityReport.ar_id', '=', 'tbl_engineers.engr_ar_id')
            ->leftJoin('tbl_program_list', 'tbl_activityReport.ar_program', '=', 'tbl_program_list.program_id')
            ->leftJoin('tbl_productLine', 'tbl_activityReport.ar_id', '=', 'tbl_productLine.ar_id')
            ->leftJoin('tbl_status_list', 'tbl_activityReport.ar_status', '=', 'tbl_status_list.status_id')
            ->where('tbl_activityReport.ar_program', 2)
            ->orderByRaw('YEAR(tbl_activityReport.ar_activityDate) DESC, 
            MONTH(tbl_activityReport.ar_activityDate) DESC, 
            DAY(tbl_activityReport.ar_activityDate) DESC')
            ->get();

        // Process the experiences data to merge product lines and product codes for the same date and name
        $processedExperiences = [];
        foreach ($experience as $experience) {
            $key = $experience->ar_project . '|' . $experience->ar_timeReported .  '|' . $experience->ar_resellers . '|' . $experience->ar_report . '|' . $experience->ar_timeExited . '|' . $experience->ProductLine;
            if (!isset($processedExperiences[$key])) {
                $processedExperiences[$key] = $experience;
                $processedExperiences[$key]->Activity = [];
                $processedExperiences[$key]->Engineers = [];
                $processedExperiences[$key]->ProductLines = [];
            }
            $productLines = explode(', ', $experience->ProductLine);
            $processedExperiences[$key]->ProductLines = array_unique(array_merge($processedExperiences[$key]->ProductLines, $productLines));

            $activity = explode(', ', $experience->ar_activity);
            $processedExperiences[$key]->Activity = array_unique(array_merge($processedExperiences[$key]->Activity, $activity));

            $multipleEngineers = explode(', ', $experience->engr_name);
            $processedExperiences[$key]->Engineers = array_unique(array_merge($processedExperiences[$key]->Engineers, $multipleEngineers));
        }

        // Concatenate the unique product lines into a single string
        foreach ($processedExperiences as $key => $experience) {

            $processedExperiences[$key]->ProductLine = implode(', ', $experience->ProductLines);
            unset($processedExperiences[$key]->ProductLines); // Remove the temporary array

            $processedExperiences[$key]->ar_activity = implode(', ', $experience->Activity);
            unset($processedExperiences[$key]->Activity); // Remove the temporary array

            // Concatenate the unique engineers into a single string
            $processedExperiences[$key]->engr_name = implode(', ', $experience->Engineers);
            unset($processedExperiences[$key]->Engineers); // Remove the temporary array
        }

        // Convert the processed experiences array into a simple array
        $experience = array_values($processedExperiences);


        return view('tab-experience-center.experience-center', compact('experience'));
    }
}
