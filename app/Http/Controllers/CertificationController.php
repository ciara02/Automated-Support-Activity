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
            'ar_incDetails',
            'ar_incStatus',
            'engr_ar_id',

        )
            ->leftJoin('tbl_engineers', 'tbl_activityReport.ar_id', '=', 'tbl_engineers.engr_ar_id')
            ->leftJoin('tbl_productLine', 'tbl_activityReport.ar_id', '=', 'tbl_productLine.ar_id')
            ->leftJoin('tbl_activityType_list', 'tbl_activityReport.ar_activityType', '=', 'tbl_activityType_list.type_id ')
            ->leftJoin('tbl_exam_list', 'tbl_activityReport.ar_examType', '=', 'tbl_exam_list.exam_id ')
            ->where('ar_activityType', 33)
            ->orWhere('ar_activityType', 34)
            ->orderByRaw('YEAR(tbl_activityReport.ar_activityDate) DESC, 
            tbl_productLine.ProductLine ASC,
            MONTH(tbl_activityReport.ar_activityDate) DESC, 
            DAY(tbl_activityReport.ar_activityDate) DESC')
            ->get();

        return view('tab-certifications.certification', compact('incentives'));
    }
}
