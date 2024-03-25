<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\tbl_activityReport;
use App\Services\ProductLineQuery;
use App\Models\tbl_engineers;
use App\Models\tbl_time_list;
use Illuminate\Support\Arr;

class ExperienceCenterController extends Controller
{
    public function dashboard()
    {
        $experience = tbl_activityReport::with('engr_ExpCenter', 'program_ExpCenter', 'productLine_ExpCenter', 'status_ExpCenter', 'activity_report_ExpCenter', 'timeReported_ExpCenter', 'timeExited_ExpCenter', 'timeExpected_ExpCenter', 'participants_ExpCenter', 'productLineList', 'manyEngineers', 'manyparticipants_ExpCenter', 'actionPlan_ExpCenter','attachment_ExpCenter', 'manyactionPlan_ExpCenter')->select(
            
            'ar_activityDate',
            'ar_id',
            'ar_refNo',
            'ar_program',
            'ar_status',
            'ar_resellers',
            'ar_activity',
            'ar_project',
            'ar_timeReported',
            'ar_timeExited',
            'ar_timeExpected',
            'ar_report',
            'ar_requester',
            'ar_examName',
            'ar_title',
            'ar_takeStatus',
            'ar_score',
            'ar_examType',
            'ar_activityType',
            'ar_incDetails',
            'ar_incStatus',
            'ar_incAmount',
            'ar_resellers_contact',
            'ar_endUser',
            'ar_endUser_contact',
            'ar_endUser_loc',
            'ar_resellers_phoneEmail',
            'ar_endUser_phoneEmail',
            'ar_venue',
            'ar_custRequirements',
            'ar_activityDone',
            'ar_agreements',
            'ar_owner',
            'ar_details',
            'ar_requester',
            'ar_date_filed',
            'ar_date_needed',
            'ar_instruction',
            'ar_sendCopyTo',
            'ar_POCproductModel',
            'ar_POCassetOrCode',
            'ar_POCdateStart',
            'ar_POCdateEnd',
            'ar_prodLearned',
            'ar_trainingName',
            'ar_location',
            'ar_speakers',
            'ar_attendeesBPs',
            'ar_attendeesEUs',
            'ar_attendeesMSI'

        )
            ->where('ar_program', 2)
            ->orderByRaw('YEAR(ar_activityDate) DESC, 
             MONTH(ar_activityDate) DESC, 
             DAY(ar_activityDate) DESC')->get();


        $experience = $experience->map(function ($exp) {
            // Extract product lines for each activity report
            $productLines = $exp->productLineList->pluck('ProductLine')->toArray();
            $exp->productLines = $productLines;

            $productCodes = $exp->productLineList->pluck('ProductCode')->toArray();
            $exp->productCodes = $productCodes;

            $engineers = $exp->manyEngineers->pluck('engr_name')->toArray();
            $exp->engineers = $engineers;

            $position = $exp->manyparticipants_ExpCenter->pluck('position')->toArray();
            $exp->position = $position;

            $participant = $exp->manyparticipants_ExpCenter->pluck('participant')->toArray();
            $exp->participant = $participant;
            // If you have more transformations or data preparation, you can do it here

            return $exp;
        });
        
        
        return view('tab-experience-center.experience-center', compact('experience'));
    }

    public function participantsName(Request $request)
    {
        $refNo = $request->refNo;


        $getPositionName = tbl_activityReport::with('manyparticipants_ExpCenter')
            ->where('ar_refNo', 'like', '%' . ($refNo) . '%')
            ->get();

        $resultArray = [];

        foreach ($getPositionName as $participantData) {
            $participantsData = [
                'participant' => $participantData->manyparticipants_ExpCenter->pluck('participant'),
                'position' => $participantData->manyparticipants_ExpCenter->pluck('position')
            ];
            $resultArray[] = $participantsData;
        }
        return response()->json($resultArray);
    }

    public function actionPlanRecommendation(Request $request)
    {
        $refNo = $request->refNo;
    
        $getactionPlan = tbl_activityReport::with('manyactionPlan_ExpCenter')
            ->where('ar_refNo', 'like', '%' . ($refNo) . '%')
            ->get();
    
        $actionPlanArray = [];
    
        foreach ($getactionPlan as $activityReport) {
            $actionPlans =  [
                    'targetDate' => $activityReport->manyactionPlan_ExpCenter->pluck('PlanTargetDate'),
                    'planDetails' => $activityReport->manyactionPlan_ExpCenter->pluck('PlanDetails'),
                    'planOwner' => $activityReport->manyactionPlan_ExpCenter->pluck('PlanOwner')
                ];
    
            $actionPlanArray[] = $actionPlans;
        }
    
        return response()->json($actionPlanArray);
    }

    public function getProductline(Request $request)
    {
        $term = $request->input('term');

        // Assuming `ProductLineQuery` class has a method to retrieve product lines
        $productLineQuery = new ProductLineQuery();
        $productLines = $productLineQuery->searchProductLines($term); // Assuming you have a method like this
    
        return response()->json(['data' => $productLines]);
    }
   
}
