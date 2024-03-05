<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\tbl_activityReport;
use Illuminate\Support\Facades\DB;


class CertificationController extends Controller
{
    public function fetchIncentives()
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
            'ar_refNo',
            'ProductCode',
            'ar_program',
            'program_name',
            'report_name',
            'ar_report',
            'ar_status',
            'status_name',
            'att_name',
            'att_id'
        )
            ->leftJoin('tbl_engineers', 'tbl_activityReport.ar_id', '=', 'tbl_engineers.engr_ar_id')
            ->leftJoin('tbl_productLine', 'tbl_activityReport.ar_id', '=', 'tbl_productLine.ar_id')
            ->leftJoin('tbl_activityType_list', 'tbl_activityReport.ar_activityType', '=', 'tbl_activityType_list.type_id ')
            ->leftJoin('tbl_exam_list', 'tbl_activityReport.ar_examType', '=', 'tbl_exam_list.exam_id ')
            ->leftJoin('tbl_report_list', 'tbl_activityReport.ar_report', '=', 'tbl_report_list.report_id ')
            ->leftJoin('tbl_incentives_details', 'tbl_activityReport.ar_incDetails', '=', 'tbl_incentives_details.incDetails_id ')
            ->leftJoin('tbl_incentives_status', 'tbl_activityReport.ar_incStatus', '=', 'tbl_incentives_status.incStatus_id ')
            ->leftJoin('tbl_program_list', 'tbl_activityReport.ar_program', '=', 'tbl_program_list.program_id')
            ->leftJoin('tbl_status_list', 'tbl_activityReport.ar_status', '=', 'tbl_status_list.status_id')
            ->leftJoin('tbl_attachments', 'tbl_activityReport.ar_id', '=', 'tbl_attachments.att_ar_id')
            ->where('ar_activityType', 33)
            ->orWhere('ar_activityType', 34)
            ->orderByRaw('YEAR(tbl_activityReport.ar_activityDate) DESC, 
            tbl_productLine.ProductLine ASC,
            MONTH(tbl_activityReport.ar_activityDate) DESC, 
            DAY(tbl_activityReport.ar_activityDate) DESC')
            ->get();


        // Process the incentives data to merge product lines for the same date and name
        // Process the incentives data to merge product lines and product codes for the same date and name
        $processedIncentives = [];
        foreach ($incentives as $incentive) {
            $key = $incentive->ar_activityDate . '|' . $incentive->engr_name;
            if (!isset($processedIncentives[$key])) {
                // Initialize the arrays to store unique values
                $processedIncentives[$key] = $incentive;
                $processedIncentives[$key]->ProductLines = [];
                $processedIncentives[$key]->ProductCodes = [];
            }

            // Split the product lines and remove duplicates
            $productLines = explode(', ', $incentive->ProductLine);
            $processedIncentives[$key]->ProductLines = array_unique(array_merge($processedIncentives[$key]->ProductLines, $productLines));

            // Split the product codes and remove duplicates
            $productCodes = explode(', ', $incentive->ProductCode);
            $processedIncentives[$key]->ProductCodes = array_unique(array_merge($processedIncentives[$key]->ProductCodes, $productCodes));
        }

        // Concatenate the unique product lines into a single string
        foreach ($processedIncentives as $key => $incentive) {
            $processedIncentives[$key]->ProductLine = implode(', ', $incentive->ProductLines);
            unset($processedIncentives[$key]->ProductLines); // Remove the temporary array

            // Concatenate the unique product codes into a single string
            $processedIncentives[$key]->ProductCode = implode(', ', $incentive->ProductCodes);
            unset($processedIncentives[$key]->ProductCodes); // Remove the temporary array
        }

        // Convert the processed incentives array into a simple array
        $incentives = array_values($processedIncentives);

        // Pass the data to the view
        // return view('tab-certifications.certification', compact('incentives'));
        return $incentives;
    }

    public function index() {
        $incentives = $this->fetchIncentives();
        return view('tab-certifications.certification', compact('incentives'));
    }

    public function print($columnOrder = null) {
        $incentives = $this->fetchIncentives();
        // Assuming $columnOrder is a comma-separated string, convert it to an array
        $columnOrderArray = explode(',', $columnOrder);
        // dd($columnOrderArray);
        return view('tab-certifications.print', compact('incentives', 'columnOrderArray'));
    }    
    
}
