<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class tbl_projectSignOff extends Model
{

    public $timestamps = false;
    protected $table = 'tbl_projectSignoff';
 
    protected $primaryKey = 'id';
    protected $fillable = [
        'deliverables'
    ];
    use HasFactory;

    public function getProjSignoffApprovers(){
        return $this->hasMany(tbl_projectSignoffApproval::class, 'project_signoff_id', 'id');
    }
}
