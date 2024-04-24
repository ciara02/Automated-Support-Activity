<?php

namespace App\Http\Controllers;

use App\Models\tbl_business_unit;
use App\Services\ProjectQuery;
use Illuminate\Http\Request;
use App\Models\tbl_engineers;
use App\Models\tbl_project_list;
use App\Models\tbl_projectSignOff;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\DB;

class ISupportController extends Controller
{
    // IMPLEMENTATION MENU
    public function fetchImplementationProjects($projTypeId)
    {
        return tbl_project_list::with('businessUnit', 'financial_status', 'project_signoff', 'doer_engineers')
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
            ->where('proj_type_id', $projTypeId)
            ->get()
            ->map(function ($project) {
                $status = optional($project->project_signoff)->status ?? null;
                $project->signoff = $this->convertStatusToWord($status);

                // Inserting the new query here
                $doerEngineers = $project->doer_engineers ?? collect([]);
                $project->stored_values = $doerEngineers->map(function ($engineer) {
                    return [
                        'engName' => $engineer->eng_name,
                    ];
                });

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
        $implementationProjects = $this->fetchImplementationProjects(1);

        return view('tab-isupport-service.implementation.index', compact('implementationProjects'));
    }

    public function implementationPrint()
    {
        $implementationProjects = $this->fetchImplementationProjects(1);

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
        $implementationProjects = $this->fetchImplementationProjects(2);

        return view('tab-isupport-service.maintenance-agreement.index', compact('implementationProjects'));
    }

    public function maintenanceAgreementCreate()
    {
        return view('tab-isupport-service.maintenance-agreement.create');
    }

    public function maintenanceAgreementPrint()
    {
        $implementationProjects = $this->fetchImplementationProjects(2);

        return view('tab-isupport-service.maintenance-agreement.print', compact('implementationProjects'));
    }

    // PROJECT SIGN-OFF MENU
    public function projectSignOffIndex()
    {
        return view('tab-isupport-service.project-sign-off.index');
    }

    public function projectSignOffSearch(Request $request)
    {
        $dateFrom = $request->input('dateFrom');
        $dateTo = $request->input('dateTo');
        $engineers = $request->input('engineers');

        $projects = tbl_projectSignOff::select(
            'tbl_project_list.*',
            'tbl_business_unit.business_unit',
            'tbl_projectSignoff.date_created',
            DB::raw("STUFF((SELECT ', ' + eng_name
                FROM tbl_projectMember
                WHERE project_id = tbl_project_list.id
                FOR XML PATH(''), TYPE).value('.', 'NVARCHAR(MAX)'), 1, 2, ' ') AS ProjectMember"),
            'tbl_projectSignoff.status'
        )
            ->join('tbl_project_list', 'tbl_project_list.id', '=', 'tbl_projectSignoff.project_id')
            ->join('tbl_business_unit', 'tbl_project_list.business_unit_id', '=', 'tbl_business_unit.id')
            ->when($dateFrom && $dateTo, function ($query) use ($dateFrom, $dateTo) {
                $query->whereBetween('tbl_projectSignoff.date_created', [$dateFrom, $dateTo]);
            })
            ->when($engineers, function ($query) use ($engineers) {
                $query->whereIn('tbl_projectSignoff.project_id', function ($subquery) use ($engineers) {
                    $subquery->select('project_id')
                        ->from('tbl_projectMember')
                        ->whereIn('eng_name', $engineers);
                });
            })
            ->get();

        return view('tab-isupport-service.project-sign-off.index', compact('projects'));
    }

    public function projectSignOffPrint(Request $request)
    {
        $dateFrom = $request->input('dateFrom');
        $dateTo = $request->input('dateTo');
        $engineers = $request->input('engineers');

        $projects = tbl_projectSignOff::select(
            'tbl_project_list.*',
            'tbl_business_unit.business_unit',
            'tbl_projectSignoff.date_created',
            DB::raw("STUFF((SELECT ', ' + eng_name
                FROM tbl_projectMember
                WHERE project_id = tbl_project_list.id
                FOR XML PATH(''), TYPE).value('.', 'NVARCHAR(MAX)'), 1, 2, ' ') AS ProjectMember"),
            'tbl_projectSignoff.status'
        )
            ->join('tbl_project_list', 'tbl_project_list.id', '=', 'tbl_projectSignoff.project_id')
            ->join('tbl_business_unit', 'tbl_project_list.business_unit_id', '=', 'tbl_business_unit.id')
            ->when($dateFrom && $dateTo, function ($query) use ($dateFrom, $dateTo) {
                $query->whereBetween('tbl_projectSignoff.date_created', [$dateFrom, $dateTo]);
            })
            ->when($engineers, function ($query) use ($engineers) {
                $query->whereIn('tbl_projectSignoff.project_id', function ($subquery) use ($engineers) {
                    $subquery->select('project_id')
                        ->from('tbl_projectMember')
                        ->whereIn('eng_name', $engineers);
                });
            })
            ->get();

        return view('tab-isupport-service.project-sign-off.print', compact('projects'));
    }

    public function getERPprojectCode(Request $request)
    {
        $term = $request->input('term');
    
        // Assuming `ProjectQuery` class has a method to retrieve ERP project codes
        $projectCodeQuery = new ProjectQuery();
        $projectCodes = $projectCodeQuery->get_ERPprojects($term); // Assuming you have a method like this
    
        // Extract only the `code` property from each item in the result array
        $projectCodes = array_map(function ($project) {
            return $project->code;
        }, $projectCodes);
    
        return response()->json(['data' => $projectCodes]);
    }

    public function getERPBusinessUnit(Request $request)
    {
        $term = $request->input('term');
    
        // Assuming `ProjectQuery` class has a method to retrieve ERP business units
        $businessUnitQuery = new ProjectQuery();
        $businessUnit = $businessUnitQuery->get_ERP_BusinessUnit($term); // Assuming you have a method like this
    
    
        return response()->json(['data' => $businessUnit]);
    }
    
    public function storeProjectOpp(Request $request){
        try{
            $validatedData = $request->validate([
                'projectCode' => 'required',
                'projectPeriodFrom'=> 'nullable',
                'projectPeriodTo'=> 'nullable',
                'projectName'=> 'required',
                'serviceCategory'=> 'required',
                'createdBy_Input'=> 'nullable',
                'projectManager'=> 'required',
                'businessUnit'=> 'nullable',
                'productLine'=> 'nullable',
                'or'=> 'nullable',
                'inv'=> 'nullable',
                'mbs'=> 'nullable',

            ]);
            $businessUnitValue= $request->input('businessUnit');
            $tbl_project = new tbl_project_list();
            $tbl_project->proj_code =  $validatedData['projectCode'];
            $tbl_project->proj_startDate = isset($validatedData['projectPeriodFrom']) ? $validatedData['projectPeriodFrom'] : null;
            $tbl_project->proj_endDate = isset($validatedData['projectPeriodTo']) ? $validatedData['projectPeriodTo'] : null;
            $tbl_project->proj_name =  $validatedData['projectName'];
            $tbl_project->service_category =  $validatedData['serviceCategory'];
            $tbl_project->created_by = $validatedData['createdBy_Input'];
            $tbl_project->PM = $validatedData['projectManager'];
            $tbl_project->business_unit = $validatedData['businessUnit'];
            $tbl_project->product_line = $validatedData['productLine'];
            $tbl_project->original_receipt = $validatedData['or'];
            $tbl_project->inv = $validatedData['inv'];
            $tbl_project->mbs = $validatedData['mbs'];

            // dd($request->all());
            $tbl_project->save();
           
            return redirect()->route('tab-isupport-service.implementation.index');
        } catch (ValidationException $e) {
            // Handle validation errors
            dd($e->getMessage());
        }
    }
}
