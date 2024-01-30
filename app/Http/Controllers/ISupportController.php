<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\tbl_engineers;
use App\Models\tbl_project_list;

class ISupportController extends Controller
{
    public function implementationIndex()
    {
        $implementationProjects = tbl_project_list::with('businessUnit', 'financial_status', 'project_signoff')
            ->select(
                'proj_code',
                'proj_name',
                'created_date',
                'business_unit_id',
                'product_line',
                'service_category',
                'original_receipt',
                'inv',
                'mbs',
                'po_number',
                'so_number',
                'ft_number',
                'proj_startDate',
                'proj_endDate',
                'proj_amount',
                'status',
                'reseller',
                'endUser',
                'manday',
                'id',
                'special_instruction'
            )
            ->get();

        // Convert Project Sign Off "Status" into strings
        $implementationProjects = $implementationProjects->map(function ($project) {
            $status = optional($project->project_signoff)->status ?? null;
            $project->signoff = $this->convertStatusToWord($status);
            return $project;
        });

        // return view('tab-report.index', compact('implementationProjects'));

        return view('tab-isupport-service.implementation.index', compact('implementationProjects'));
    }

    private function convertStatusToWord($status)
    {
        switch ($status) {
            case 1:
                return 'Draft';
            case 2:
                return 'For Approval';
            case 3:
                return 'Approved';
            case 4:
                return 'Disapproved';
            default:
                return 'Unknown Status';
        }
    }

    public function implementationCreate()
    {
        return view('tab-isupport-service.implementation.create');
    }

    public function getEngineers(Request $request)
    {
        $term = $request->input('term'); // Get the search term from the request

        $engineers = tbl_engineers::where('engr_name', 'like', "%$term%")
            ->distinct()
            ->orderBy('engr_name')
            ->pluck('engr_name');

        return response()->json(['data' => $engineers]);
    }
}
