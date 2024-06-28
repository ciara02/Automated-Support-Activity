<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class tbl_activityReport extends Model
{
    public $timestamps = false;
    protected $fillable = [
        // Add other fillable attributes here
        'ar_id',
        'ar_refNo',
        'ar_requester',
        'ar_date_filed',
        'ar_date_needed',
        'ar_activity',
        'ar_instruction',
        'ar_sendCopyTo',
        'ar_resellers',
        'ar_resellers_contact',
        'ar_resellers_phoneEmail',
        'ar_endUser',
        'ar_endUser_contact',
        'ar_endUser_loc',
        'ar_activityDate',
        'ar_timeReported',
        'ar_timeExited',
        'ar_productLine',
        'ar_productCode',
        'ar_timeExpected',
        'ar_venue',
        'ar_activityType',
        'ar_program',
        'ar_venue',
        'ar_prodLearned',
        'ar_trainingName',
        'ar_location',
        'ar_speakers',
        'ar_attendeesBPs',
        'ar_attendeesEUs',
        'ar_attendeesMSI',
        'ar_title',
        'ar_examName',
        'ar_takeStatus',
        'ar_score',
        'ar_examType',
        'ar_incDetails',
        'ar_incAmount',
        'ar_incStatus',
        'ar_topic',
        'ar_POCproductModel',
        'ar_POCassetOrCode',
        'ar_POCdateStart',
        'ar_POCdateEnd',
        'ar_recipientBPs',
        'ar_recipientEUs',
        'ar_project',
        'ar_compPercent',
        'ar_perfectAtt',
        'ar_memoIssued',
        'ar_memoDetails',
        'ar_feedbackEngr',
        'ar_rating',
        'ar_dateStart',
        'ar_dateEnd',

    ];
    protected $table = 'tbl_activityReport';
    protected $primaryKey = 'ar_id';
    use HasFactory;

    //Activity Report Engineer
    public function act_reportEngr()
    {
        return $this->belongsTo(tbl_engineers::class, 'ar_id', 'engr_ar_id');
    }
    //End of Activity Report Engineer

    public function engr()
    {
        return $this->belongsTo(tbl_engineers::class, 'engr_ar_id', 'ar_id');
    }


    public function timeFrom()
    {
        return $this->belongsTo(tbl_time_list::class, 'ar_timeReported', 'key_id');
    }

    public function timeTo()
    {
        return $this->belongsTo(tbl_time_list::class, 'ar_timeExited', 'key_id');
    }


    public function category()
    {

        return $this->belongsTo(tbl_report_list::class, 'ar_report', 'report_id');
    }

    public function activitytype()
    {
        return $this->belongsTo(tbl_activityType_list::class, 'ar_activityType', 'type_id');
    }

    public function prod_line()
    {

        return $this->belongsTo(tbl_productLine::class, 'ar_id', 'ar_id');
    }

    public function statustype()
    {
        return $this->belongsTo(tbl_status_list::class, 'ar_status', 'status_id');
    }

    public function productLines()
    {
        return $this->hasMany(tbl_productLine::class, 'ar_id', 'ar_id');
    }

    // Mandays Relationship
    public function projectname()
    {
        return $this->belongsTo(tbl_project_list::class, 'ar_project', 'id');
    }

    public function MandayEngr()
    {
        return $this->belongsTo(tbl_engineers::class, 'ar_id', 'engr_ar_id');
    }

    public function MandaytimeFrom()
    {
        return $this->belongsTo(tbl_time_list::class, 'ar_timeReported', 'key_id');
    }

    public function MandaytimeTo()
    {
        return $this->belongsTo(tbl_time_list::class, 'ar_timeExited', 'key_id');
    }

    //Activity Completion Acceptance Relationship

    public function ActCompletionEngr()
    {
        return $this->belongsTo(tbl_engineers::class, 'ar_id', 'engr_ar_id');
    }

    public function ActCompletioncategory()
    {
        return $this->belongsTo(tbl_report_list::class, 'ar_report', 'report_id');
    }

    public function ActCompletionActivityType()
    {
        return $this->belongsTo(tbl_activityType_list::class, 'ar_activityType', 'type_id');
    }

    public function ActCompletionproductLines()
    {
        return $this->belongsTo(tbl_productLine::class, 'ar_id', 'ar_id');
    }

    public function ActCompletionStatus()
    {

        return $this->belongsTo(tbl_activityAcceptance::class, 'ar_id', 'aa_activity_report');
    }

    public function actCompletionProjectList()
    {
        return $this->belongsTo(tbl_project_list::class, 'ar_project', 'id');
    }

    //Activity Completion Approver Relationship


    public function ActivityAcceptance()
    {

        return $this->belongsTo(tbl_activityAcceptance::class, 'ar_id', 'aa_activity_report');
    }

    // Reports Manday

    // Mandays Relationship

    public function Getprojectname()
    {
        return $this->belongsTo(tbl_project_list::class, 'ar_project', 'id');
    }

    public function GetMandayEngr()
    {
        return $this->belongsTo(tbl_engineers::class, 'ar_id', 'engr_ar_id');
    }

    public function GetMandaytimeFrom()
    {
        return $this->belongsTo(tbl_time_list::class, 'ar_timeReported', 'key_id');
    }

    public function GetMandaytimeTo()
    {
        return $this->belongsTo(tbl_time_list::class, 'ar_timeExited', 'key_id');
    }


    ///Experience Center

    public function engr_ExpCenter()
    {
        return $this->belongsTo(tbl_engineers::class, 'ar_id', 'engr_ar_id');
    }

    public function program_ExpCenter()
    {
        return $this->belongsTo(tbl_program_list::class, 'ar_program', 'program_id');
    }
    public function productLine_ExpCenter()
    {
        return $this->belongsTo(tbl_productLine::class, 'ar_id', 'ar_id');
    }
    public function status_ExpCenter()
    {
        return $this->belongsTo(tbl_status_list::class, 'ar_status', 'status_id');
    }

    public function activity_report_ExpCenter()
    {
        return $this->belongsTo(tbl_activityType_list::class, 'ar_activityType', 'type_id');
    }
    public function timeReported_ExpCenter()
    {
        return $this->belongsTo(tbl_time_list::class, 'ar_timeReported', 'key_id');
    }
    public function timeExited_ExpCenter()
    {
        return $this->belongsTo(tbl_time_list::class, 'ar_timeExited', 'key_id');
    }
    public function timeExpected_ExpCenter()
    {
        return $this->belongsTo(tbl_time_list::class, 'ar_timeExpected', 'key_id');
    }
    public function participants_ExpCenter()
    {
        return $this->belongsTo(tbl_participants::class, 'ar_id', 'ar_id');
    }
    public function productLineList()
    {
        return $this->hasMany(tbl_productLine::class, 'ar_id', 'ar_id');
    }
    public function manyEngineers()
    {
        return $this->hasMany(tbl_engineers::class, 'engr_ar_id', 'ar_id');
    }
     public function manyparticipants_ExpCenter()
    {
        return $this->hasMany(tbl_participants::class, 'ar_id', 'ar_id');
    }
    public function actionPlan_ExpCenter(){
        return $this->belongsTo(tbl_actionPlan::class, 'ar_id', 'ar_id');
    }
    public function manyactionPlan_ExpCenter(){
        return $this->hasMany(tbl_actionPlan::class, 'ar_id', 'ar_id');
    }
    public function attachment_ExpCenter(){
     return $this->belongsTo(tbl_attachments::class, 'ar_id', 'att_ar_id');
    }

    // DigiKnow Per Engineer
    public function digiEngr(){
        return $this->hasMany(tbl_engineers::class, 'engr_ar_id', 'ar_id');
    }
   



    public static function getCompletionAcceptance($refNo)
    {
        return self::leftjoin('tbl_project_list', 'tbl_activityReport.ar_project', '=', 'tbl_project_list.id')
        ->select(
                'ar_id',
                'ar_refNo',
                'ar_date_filed',
                'ar_requester',
                'ar_resellers',
                'ar_resellers_contact',
                'ar_activityDate',
                'ar_endUser',
                'ar_endUser_contact',
                'ar_activity',
                'ar_activityDone',
                'proj_name'
            )
            ->where('tbl_activityReport.ar_refNo', '=', $refNo)
            ->first();


    }
   
    /////REPORT TAB

    public function report_Engr(){
        return $this->belongsTo(tbl_engineers::class, 'ar_id', 'engr_ar_id');
    }
    
    public function report_timeFrom()
    {
        return $this->belongsTo(tbl_time_list::class, 'ar_timeReported', 'key_id');
    }

    public function report_timeTo()
    {
        return $this->belongsTo(tbl_time_list::class, 'ar_timeExited', 'key_id');
    }

    public function report_timeExpected()
    {
        return $this->belongsTo(tbl_time_list::class, 'ar_timeExpected', 'key_id');
    }


    public function report_category()
    {

        return $this->belongsTo(tbl_report_list::class, 'ar_report', 'report_id');
    }

    public function report_activitytype()
    {
        return $this->belongsTo(tbl_activityType_list::class, 'ar_activityType', 'type_id');
    }

  public function report_statustype()
    {
        return $this->belongsTo(tbl_status_list::class, 'ar_status', 'status_id');
    }

    public function report_productLines()
    {
        return $this->belongsTo(tbl_productLine::class, 'ar_id', 'ar_id');
    }

    public function report_projectname()
    {
        return $this->belongsTo(tbl_project_list::class, 'ar_project', 'id');
    }

    public function report_program()
    {
        return $this->belongsTo(tbl_program_list::class, 'ar_program', 'program_id');
    }

    public function report_manyparticipants()
    {
        return $this->hasMany(tbl_participants::class, 'ar_id', 'ar_id');
    }

    public function report_incStatus()
    {
        return $this->belongsTo(tbl_incentives_status::class, 'ar_incStatus', 'incStatus_id');
    }
    public function report_incDetails()
    {
        return $this->belongsTo(tbl_incentives_details::class, 'ar_incDetails', 'incDetails_id');
    }
    public function report_examType()
    {
        return $this->belongsTo(tbl_exam_list::class, 'ar_examType', 'exam_id');
    }

}



