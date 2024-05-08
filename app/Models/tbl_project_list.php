<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class tbl_project_list extends Model
{

    public $timestamps = false;

    protected $primaryKey = 'id';


    protected $table = 'tbl_project_list';

    protected $fillable = [
        'proj_code',
        'proj_startDate',
        'proj_endDate',
        'proj_name',
        'service_category',
        'created_by',
        'PM',
        'business_unit',
        'product_line',
        'inv',
        'mbs',
        'original_receipt',
        'manday',
        'manday_cost',
        'project_net',
        'proj_amount',
        'po_number',
        'so_number',
        'ft_number',
        'special_instruction',
        'reseller',
        'rs_contact',
        'rs_email',
        'endUser',
        'eu_contact',
        'eu_email',
        'eu_location',
        'status',
        'creator_email',
        'pm_email'

    ];
    
    use HasFactory;

    public function project_type()
    {
        return $this->belongsTo(tbl_project_type_list::class, 'proj_type_id', 'id');
    }

    public function businessUnit()
    {
        return $this->belongsTo(tbl_business_unit::class, 'business_unit_id', 'id');
    }

    public function financial_status(){
        return $this->belongsTo(tbl_payment::class, 'id', 'project_id');
    }

    public function project_signoff(){
        return $this->belongsTo(tbl_projectSignoff::class, 'id', 'project_id');
    }

    public function doer_engineers(){
        return $this->hasMany(tbl_projectMember::class, 'project_id', 'id');
    }

    public function getproj_member() {
        return $this->hasOne(tbl_projectMember::class, 'project_id', 'id');
    }

    public function get_project_signoff() {
        return $this->hasOne(tbl_projectSignOff::class, 'project_id', 'id');
    }

    ////////////// Report Engineer Name ////////////////////////

    public function getProjMember(){
        return $this->hasMany(tbl_projectMember::class, 'project_id', 'id');
    }

    public function getTeamMember(){
        return $this->hasMany(tbl_projectMember::class, 'project_id', 'id');
    }

    public function cashAdvance(){
        return $this->hasOne(tbl_cashAdvance::class, 'project_id', 'id');
    }

    public function proj_attachments(){
        return $this->hasMany(tbl_proj_attachment::class, 'proj_id', 'id');
    }
}
