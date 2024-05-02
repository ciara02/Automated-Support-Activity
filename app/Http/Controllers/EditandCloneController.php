<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\tbl_actionPlan;
use App\Models\tbl_engineers;
use App\Models\tbl_project_type_list;
use App\Models\tbl_time_list;
use App\Models\tbl_prodEngineers;
use App\Models\tbl_activityReport;
use App\Models\tbl_attachments;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use App\Models\tbl_activityType_list;
use App\Models\tbl_participants;
use App\Models\tbl_productLine;
use App\Models\tbl_program_list;

class EditandCloneController extends Controller
{
    public function getReferenceforCloning()
    {
        // Get current date
        $currentDate = now();
        $formattedDate = $currentDate->format('Ymd');

        // Generate random 5-digit number
        $randomNumber = str_pad(mt_rand(1, 99999), 6, '0', STR_PAD_LEFT);

        // Combine date and random number to create the ASA number
        $asaNumber = $formattedDate . '-' . $randomNumber;

        return response()->json( $asaNumber);
    }

    public function saveCloneModal (Request $request){
    //     $report = $request->input('report');
    //     $status = $request->input('status');
    //     $projname = $request->input('projname');
    //     $projtype = $request->input('projtype');

    //     $reportconvert = 0;
    //     $statusconvert = 0;
    //     $projtypeconvert = 0;

    //     switch ($report) {
    //         case "Support Request":
    //             $reportconvert = 1;
    //             break;
    //         case "iSupport Services":
    //             $reportconvert = 2;
    //             break;
    //         case "Client Calls":
    //             $reportconvert = 3;
    //             break;
    //         case "Internal Enablement":
    //             $reportconvert = 4;
    //             break;
    //         case "Partner Enablement/Recruitment":
    //             $reportconvert = 5;
    //             break;
    //         case "Supporting Activity":
    //             $reportconvert = 6;
    //             break;
    //         case "Skills Development":
    //             $reportconvert = 7;
    //             break;
    //         case "Others":
    //             $reportconvert = 8;
    //             break;
    //         default:
    //             // Handle default case
    //             break;
    //         }

    //         switch ($status) {
    //             case "Pending":
    //                  $statusconvert = 1;
    //                 break;
    //             case "Cancelled":
    //                  $statusconvert = 2;
    //                 break;
    //             case "Activity Report being created":
    //                  $statusconvert = 3;
    //                 break;
    //             case "Completed":
    //                  $statusconvert = 4;
    //                 break;
    //             default:
    //                 // Handle default case
    //                 break;
    //             }

    // // Save the data to tbl_activityReport
    // $activityReport = new tbl_activityReport();
    // $activityReport->ar_report = $reportconvert;
    // $activityReport->ar_status = $statusconvert;
    // $activityReport->save();
    
    //  // Return success message
    //  return response()->json(['message' => 'Data saved successfully'], 200);
     
    }
}
