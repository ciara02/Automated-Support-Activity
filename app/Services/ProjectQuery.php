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
    
    public function get_ERP_BusinessUnit($term)
	{
		$erpBusinessUnit = "SELECT DISTINCT a.flex_value
  			  FROM   fnd_flex_values_vl A, fnd_flex_value_sets b
 			  WHERE  A.flex_value_set_id = b.flex_value_set_id
        	   AND flex_value_set_name = 'MSI_DFF_BUSINESS UNIT'
        	   AND A.ENABLED_FLAG = 'Y'
               AND (a.flex_value LIKE '%$term%')
			  ORDER BY   a.flex_value";

        return DB::connection(self::connection)->select($erpBusinessUnit);
	}
}
