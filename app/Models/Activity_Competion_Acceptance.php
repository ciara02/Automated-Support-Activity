<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Activity_Competion_Acceptance extends Model
{
    use HasFactory;

    protected $table = 'tbl_activityReport';
    protected $primaryKey = 'ar_id';

    public static function searchCompletionAcceptanceReport($startDate = null, $endDate = null, $engineerName = null)
    {
        $query = self::baseQuery();

        if (!empty($startDate) && !empty($endDate)) {
            $query->whereBetween('tbl_activityReport.ar_activityDate', [$startDate, $endDate]);
        }

        if (!empty($engineerName)) {
            if (is_array($engineerName)) {
                $query->whereIn('tbl_engineers.engr_name', $engineerName);
            } else {
                $query->where('tbl_engineers.engr_name', 'like', '%' . $engineerName . '%');
            }
        }

        return $query->get();
    }

    public static function getLimitedCompletionAcceptanceReport()
    {
        return self::baseQuery()->take(100)->get();
    }

    protected static function baseQuery()
    {
        return self::leftjoin('tbl_activityAcceptance', 'tbl_activityReport.ar_id', '=', 'tbl_activityAcceptance.aa_activity_report')
            ->leftjoin('tbl_activityAcceptanceApproval', 'tbl_activityAcceptance.aa_id', '=', 'tbl_activityAcceptanceApproval.aaa_id')
            ->leftjoin('tbl_engineers', 'tbl_activityReport.ar_id', '=', 'tbl_engineers.engr_ar_id')
            ->leftjoin('tbl_report_list', 'tbl_activityReport.ar_report', '=', 'tbl_report_list.report_id')
            ->leftjoin('tbl_activityType_list', 'tbl_activityReport.ar_activityType', '=', 'tbl_activityType_list.type_id')
            ->leftjoin('tbl_productLine', 'tbl_activityReport.ar_id', '=', 'tbl_productLine.ar_id')
            ->leftjoin('tbl_project_list', 'tbl_activityReport.ar_project', '=', 'tbl_project_list.id')
            ->select(
                'tbl_activityReport.ar_id',
                'tbl_activityReport.ar_activityDate',
                'tbl_activityReport.ar_activityDone',
                'tbl_activityReport.ar_resellers_contact',
                'tbl_activityReport.ar_endUser_contact',
                'tbl_project_list.rs_contact',
                'tbl_project_list.eu_contact',
                'tbl_project_list.proj_name',
                'tbl_engineers.engr_name',
                'tbl_activityReport.ar_refNo',
                'tbl_activityReport.ar_activity',
                'tbl_activityReport.ar_resellers',
                'tbl_activityReport.ar_endUser',
                'tbl_report_list.report_name',
                'tbl_activityType_list.type_name',
                'tbl_activityAcceptance.aa_status',
                'tbl_activityAcceptance.aa_created_by',
                'tbl_activityAcceptance.aa_date_created',
                'tbl_productLine.ProductLine',
                
            )
            ->whereNotNull('tbl_activityAcceptance.aa_activity_report');
    }

    public function getAaStatusAttribute()
    {
        switch ($this->attributes['aa_status']) {
            case 1:
                return 'Draft';
            case 2:
                return 'For Approval';
            case 3:
                return 'Approved';
            case 4:
                return 'Disapproved';
            default:
                return '';
        }
    }
    
}
