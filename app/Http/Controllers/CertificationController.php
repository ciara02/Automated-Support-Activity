<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\tbl_activityReport;
use Illuminate\Support\Facades\DB;


class CertificationController extends Controller
{
    public function index()
    {
        $incentives = tbl_activityReport::select(
            'ar_activityDate',
            'ar_examType',
            'engr_name',
            'exam_name',
            'ar_title',
            'ar_examName',
            'type_name',
            'ar_score',
            'ar_takeStatus',
            'incDetails_name',
            'incStatus_name',
            'engr_ar_id',
            'ProductLine',
            'ar_incAmount',
            'ar_productCode',
            'ar_refNo'

        )
            ->leftJoin('tbl_engineers', 'tbl_activityReport.ar_id', '=', 'tbl_engineers.engr_ar_id')
            ->leftJoin('tbl_productLine', 'tbl_activityReport.ar_id', '=', 'tbl_productLine.ar_id')
            ->leftJoin('tbl_activityType_list', 'tbl_activityReport.ar_activityType', '=', 'tbl_activityType_list.type_id ')
            ->leftJoin('tbl_exam_list', 'tbl_activityReport.ar_examType', '=', 'tbl_exam_list.exam_id ')
            ->leftJoin('tbl_incentives_details', 'tbl_activityReport.ar_incDetails', '=', 'tbl_incentives_details.incDetails_id ')
            ->leftJoin('tbl_incentives_status', 'tbl_activityReport.ar_incStatus', '=', 'tbl_incentives_status.incStatus_id ')
            ->where('ar_activityType', 33)
            ->orWhere('ar_activityType', 34)
            ->orderByRaw('YEAR(tbl_activityReport.ar_activityDate) DESC, 
            tbl_productLine.ProductLine ASC,
            MONTH(tbl_activityReport.ar_activityDate) DESC, 
            DAY(tbl_activityReport.ar_activityDate) DESC')
            ->get();


        // Process the incentives data to merge product lines for the same date and name
        $processedIncentives = [];
        foreach ($incentives as $incentive) {
            $key = $incentive->ar_activityDate . '|' . $incentive->engr_name;
            if (!isset($processedIncentives[$key])) {
                // Initialize the ProductLine as an array to store unique values
                $processedIncentives[$key] = $incentive;
                $processedIncentives[$key]->ProductLines = [];
            }

            // Split the product lines and remove duplicates
            $productLines = explode(', ', $incentive->ProductLine);
            $processedIncentives[$key]->ProductLines = array_unique(array_merge($processedIncentives[$key]->ProductLines, $productLines));
        }

        // Concatenate the unique product lines into a single string
        foreach ($processedIncentives as $key => $incentive) {
            $processedIncentives[$key]->ProductLine = implode(', ', $incentive->ProductLines);
            unset($processedIncentives[$key]->ProductLines); // Remove the temporary array
        }

        // Convert the processed incentives array into a simple array
        $incentives = array_values($processedIncentives);

        // Pass the data to the view
        return view('tab-certifications.certification', compact('incentives'));
    }
}
