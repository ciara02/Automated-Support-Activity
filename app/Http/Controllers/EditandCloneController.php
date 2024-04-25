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
}
