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
        $experience = tbl_activityReport::getDashboardData();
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
