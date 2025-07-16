<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class tbl_cash_request_histories extends Model
{
    use HasFactory;
    public $timestamps = false;

    protected $fillable = [
        'proj_ref_id',
        'action',
        'comments',
        'performed_by',
        'performed_at',
    ];
}
