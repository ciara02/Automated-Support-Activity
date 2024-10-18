<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;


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

    public function projectSignOffSearch($dateFrom, $dateTo, $engineers)
    {
         // Adjust the model and cache key as per your requirement
        // return Cache::remember("project_signoff_search_{$dateFrom}_{$dateTo}_{$engineers}", 60, function () use ($dateFrom, $dateTo, $engineers) {
        return $this->select(
            'tbl_project_list.*',
            'tbl_project_list.id',
            'tbl_business_unit.business_unit',
            'tbl_projectSignoff.date_created',
            'tbl_projectSignoff.deliverables',
            'tbl_project_signoff_attachment.attachment',
            DB::raw("STUFF((SELECT ', ' + eng_name
                FROM tbl_projectMember
                WHERE project_id = tbl_project_list.id
                FOR XML PATH(''), TYPE).value('.', 'NVARCHAR(MAX)'), 1, 2, ' ') AS ProjectMember"),
            'tbl_projectSignoff.status'
        )
        ->leftJoin('tbl_project_list', 'tbl_project_list.id', '=', 'tbl_projectSignoff.project_id')
        ->leftJoin('tbl_business_unit', 'tbl_project_list.business_unit_id', '=', 'tbl_business_unit.id')
        ->leftJoin('tbl_project_signoff_attachment', 'tbl_project_signoff_attachment.project_id', '=', 'tbl_projectSignoff.project_id')
        ->when($dateFrom && $dateTo, function ($query) use ($dateFrom, $dateTo) {
            $query->whereDate('tbl_projectSignoff.date_created', '>=', $dateFrom)
                  ->whereDate('tbl_projectSignoff.date_created', '<=', $dateTo);
        })
        ->when($engineers, function ($query) use ($engineers) {
            $query->whereIn('tbl_projectSignoff.project_id', function ($subquery) use ($engineers) {
                $subquery->select('project_id')
                        ->from('tbl_projectMember')
                        ->whereIn('eng_name', (array) $engineers);
            });
        })
        ->get();

    // });
}
}


