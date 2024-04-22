<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class ProjectQuery extends Model
{
    use HasFactory;

    protected const connection = 'oracle';

    public function get_ERPprojects($term)
    {
        $erpProjectCode = "SELECT LOOKUP_CODE AS code
                           FROM  FND_LOOKUP_VALUES_VL
                           WHERE LOOKUP_TYPE  = 'MSI TPS PROJECTS'
                           AND (LOOKUP_CODE LIKE '%$term%')
                           ORDER BY code ASC";
    
        return DB::connection(self::connection)->select($erpProjectCode);
    }
    
    
}
