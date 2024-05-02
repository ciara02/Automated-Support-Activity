<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class tbl_projectSignOff extends Model
{
    protected $table = 'tbl_projectSignoff';
    use HasFactory;

    public function getProjSignoffApprovers(){
        return $this->hasMany(tbl_projectSignoffApproval::class, 'project_signoff_id', 'id');
    }
}
