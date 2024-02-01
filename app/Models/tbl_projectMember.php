<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class tbl_projectMember extends Model
{
    protected $table = 'tbl_projectMember';
    protected $primaryKey = 'project_member_id';
    use HasFactory;
}
