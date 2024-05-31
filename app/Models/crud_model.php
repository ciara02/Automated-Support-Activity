<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class crud_model extends Model
{
    protected $table = 'tbl_activityReport';
   

    public static function ActivityReportFirst100(){
        return self::leftjoin('tbl_engineers', 'tbl_activityReport.ar_id', '=', 'tbl_engineers.engr_ar_id')
        ->leftjoin('tbl_time_list as tr', 'tbl_activityReport.ar_timeReported', '=', 'tr.key_id')
        ->leftjoin('tbl_time_list as t_exited', 'tbl_activityReport.ar_timeExited', '=', 't_exited.key_id')
        ->leftjoin('tbl_report_list', 'tbl_activityReport.ar_report', '=', 'tbl_report_list.report_id')
        ->leftjoin('tbl_activityType_list', 'tbl_activityReport.ar_activityType', '=', 'tbl_activityType_list.type_id')
        ->leftjoin('tbl_productLine', 'tbl_activityReport.ar_id', '=', 'tbl_productLine.ar_id')
        ->leftjoin('tbl_status_list', 'tbl_activityReport.ar_status', '=', 'tbl_status_list.status_id')
        ->leftjoin('tbl_program_list', 'tbl_activityReport.ar_program', '=', 'tbl_program_list.program_id')
        ->select(
            'ar_activityDate',
            'ar_date_filed',
            'ar_refNo',
            'engr_name',
            'tr.key_time as time_reported',
            't_exited.key_time as time_exited',
            'report_name',
            'type_name',
            'ProductLine',
            'ar_activity',
            'ar_resellers',
            'ar_venue',
            'status_name',
            'program_name',
        )
        ->orderByRaw('ar_activityDate desc')
        ->take(100)
        ->get();
    }
}
