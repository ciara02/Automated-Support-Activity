<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\tbl_engineers;
use App\Models\tbl_project_list;

class ISupportController extends Controller
{   
    // IMPLEMENTATION MENU
    public function fetchImplementationProjects()
    {
        return tbl_project_list::with('businessUnit', 'financial_status', 'project_signoff')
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
            ->get()
            ->map(function ($project) {
                $status = optional($project->project_signoff)->status ?? null;
                $project->signoff = $this->convertStatusToWord($status);
                return $project;
            });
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

    public function implementationIndex()
    {
        $implementationProjects = $this->fetchImplementationProjects();

        return view('tab-isupport-service.implementation.index', compact('implementationProjects'));
    }

    public function implementationPrint()
    {
        $implementationProjects = $this->fetchImplementationProjects();

        return view('tab-isupport-service.implementation.print', compact('implementationProjects'));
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

    // MAINTENANCE AGREEMENT MENU
    public function maintenanceAgreementIndex()
    {
        $implementationProjects = $this->fetchImplementationProjects();

        return view('tab-isupport-service.maintenance-agreement.index', compact('implementationProjects'));
    }

    public function maintenanceAgreementCreate()
    {
        return view('tab-isupport-service.maintenance-agreement.create');
    }

    public function maintenanceAgreementPrint()
    {
        $implementationProjects = $this->fetchImplementationProjects();

        return view('tab-isupport-service.maintenance-agreement.print', compact('implementationProjects'));
    }

    // PROJECT SIGN-OFF MENU
    public function projectSignOffIndex()
    {
        return view('tab-isupport-service.project-sign-off.index');
    }
}
