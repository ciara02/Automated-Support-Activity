<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class tbl_activityAcceptanceApproval extends Model
{
    protected $table = 'tbl_activityAcceptanceApproval';
    use HasFactory;
    public $timestamps = false;
    protected $primaryKey = 'aaa_link_hash';
}
