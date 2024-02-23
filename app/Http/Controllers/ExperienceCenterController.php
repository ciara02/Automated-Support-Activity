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
            'status_name'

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


        return view('tab-experience-center.experience-center', compact('experience'));
    }
}
