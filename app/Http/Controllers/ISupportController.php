<?php

namespace App\Http\Controllers;

use App\Models\tbl_activityReport;
use App\Models\tbl_attachments;
use App\Models\tbl_business_unit;
use App\Models\tbl_cashAdvance;
use App\Models\tbl_productLine;
use App\Models\tbl_project_signoff_attachment;
use App\Models\tbl_project_type_list;
use App\Models\tbl_time_list;
use App\Models\tbl_report_list;
use App\Models\tbl_status_list;
use App\Services\ProjectQuery;
use Illuminate\Http\Request;
use App\Models\tbl_engineers;
use App\Models\tbl_payment;
use App\Models\tbl_proj_attachment;
use App\Models\tbl_project_list;
use App\Models\tbl_projectMember;
use App\Models\tbl_projectSignOff;
use App\Models\tbl_projectSignoffApproval;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\LDAPEngineer;
use App\Models\tbl_activityType_list;
use App\Models\tbl_prodEngineers;
use App\Models\tbl_program_list;
use App\Services\ProductLineQuery;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;


class ISupportController extends Controller
{
    // IMPLEMENTATION MENU

    public function fetchImplementationProjects($projTypeId)
    {
        // Create an instance of tbl_project_list
        $projectList = new tbl_project_list();

        return $projectList->fetchImplementationProjects($projTypeId);
    }


    public function implementationIndex()
    {
        $implementationProjects = $this->fetchImplementationProjects(1);

        return view('tab-isupport-service.implementation.index', compact('implementationProjects'));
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


    public function maintenanceAgreementIndex()
    {
        $implementationProjects = $this->fetchImplementationProjects(2);

        return view('tab-isupport-service.maintenance-agreement.index', compact('implementationProjects'));
    }

    public function maintenanceAgreementCreate()
    {
        return view('tab-isupport-service.maintenance-agreement.create');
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
        $engineers = $request->input('engineer');

        // Create an instance of tbl_projectSignOff model
        $projectSignOff = new tbl_projectSignOff();

        // Use the model method to search projects
        $projects = $projectSignOff->projectSignOffSearch($dateFrom, $dateTo, $engineers);

        return view('tab-isupport-service.project-sign-off.index', compact('projects'));
    }


    public function getERPprojectCode(Request $request)
    {
        $term = $request->input('term');
        try {
            // Assuming `ProjectQuery` class has a method to retrieve ERP project codes
            $projectCodeQuery = new ProjectQuery();
            $projectCodes = $projectCodeQuery->get_ERPprojects($term);

            // Extract only the `code` property from each item in the result array
            $projectCodes = array_map(function ($project) {
                return $project->code;
            }, $projectCodes);

            return response()->json(['data' => $projectCodes]);
        } catch (\Exception $e) {
            // Log the error for debugging
            Log::error('Error fetching ERP Project Codes: ' . $e->getMessage());
            return response()->json(['data' => []], 500);
        }
    }

    public function getERPBusinessUnit(Request $request)
    {
        $term = $request->input('term');

        // Assuming `ProjectQuery` class has a method to retrieve ERP business units
        $businessUnitQuery = new ProjectQuery();
        $businessUnit = $businessUnitQuery->get_ERP_BusinessUnit($term); // Assuming you have a method like this


        return response()->json(['data' => $businessUnit]);
    }

    public function getapproversName(Request $request)
    {
        $proj_IDValue = $request->proj_id;


        $getprojectSignoff = tbl_projectSignOff::with('getProjSignoffApprovers')
            ->where('project_id', 'like', '%' . ($proj_IDValue) . '%')
            ->get();

        $actionPlanArray = [];

        foreach ($getprojectSignoff as $projectSignoff) {
            $actionPlans =  [
                'company' => $projectSignoff->getProjSignoffApprovers->pluck('company'),
                'name' => $projectSignoff->getProjSignoffApprovers->pluck('name'),
                'position' => $projectSignoff->getProjSignoffApprovers->pluck('position'),
                'email_address' => $projectSignoff->getProjSignoffApprovers->pluck('email_address'),
                'statusforApproval' => $projectSignoff->getProjSignoffApprovers->pluck('status')
            ];

            $actionPlanArray[] = $actionPlans;
        }

        return response()->json($actionPlanArray);
    }



    public function storeProjectOpp(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'projectCode' => 'required',
                'projectPeriodFrom' => 'nullable',
                'projectPeriodTo' => 'nullable',
                'projectName' => 'required',
                'serviceCategory' => 'required',
                'createdBy_Input' => 'nullable',
                'projectManager' => 'required',
                'businessUnit' => 'nullable',
                'iSupport_product_input' => 'nullable',
                'projectType' => 'nullable',
                'or' => 'nullable',
                'inv' => 'nullable',
                'mbs' => 'nullable',
                'projectMandays' => 'required',
                'projectAmountGross' => 'required',
                'perMondayCost' => 'nullable',
                'projectAmountNet' => 'nullable',
                'poNumber' => 'required',
                'soNumber' => 'required',
                'ftNumber' => 'nullable',
                'specialInstruction' => 'nullable',
                'resellers' => 'nullable',
                'resellers_Contact' => 'nullable',
                'resellerPhoneEmail' => 'nullable',
                'endUser' => 'nullable',
                'endUserContactNumber' => 'nullable',
                'endUserPhoneEmail' => 'nullable',
                'endUserLocation' => 'nullable',
                'status' => 'nullable',
                'email' => 'nullable',
                'pm_email' => 'nullable',
                'created_date' => 'nullable',

                'implementationSupportingDocument' => 'nullable|image|mimes:jpeg,png,jpg,gif,pdf|max:10240', // Adjust the maximum file size as needed


            ]);
     
            $cashAdvance = $request->input('cashAdvance');
            $teamMembers = $request->input('engineers');
            $teamMembersEmail = $request->input('tm_email');
            $projectManagerEmail = $request->input('pm_email');
            $dateAssigned = $request->input('created_dateTM');
            $teamMembersEmailArray = explode(',', $teamMembersEmail[0]);
            $teamMembersDateAssigned = explode(',', $dateAssigned[0]);


            $tbl_project = new tbl_project_list();           

            $tbl_project->project_net = $validatedData['projectAmountNet'];
            $tbl_project->manday_cost = $validatedData['perMondayCost'];
            $tbl_project->proj_code =  $validatedData['projectCode'];
            $tbl_project->proj_startDate = $validatedData['projectPeriodFrom'] ?? null;
            $tbl_project->proj_endDate = $validatedData['projectPeriodTo'] ?? null;
            $tbl_project->proj_name =  $validatedData['projectName'];
            $tbl_project->service_category =  $validatedData['serviceCategory'];
            $tbl_project->created_by = $validatedData['createdBy_Input'];
            $tbl_project->PM = $validatedData['projectManager'];
            $tbl_project->business_unit = $validatedData['businessUnit'] ?? null;
            $tbl_project->product_line = $validatedData['iSupport_product_input'] ?? null;
            $tbl_project->proj_type_id = $validatedData['projectType'] ?? null;
            $tbl_project->original_receipt = $validatedData['or'] ?? null;
            $tbl_project->inv = $validatedData['inv'] ?? null;
            $tbl_project->mbs = $validatedData['mbs'] ?? null;
            $tbl_project->manday = $validatedData['projectMandays'];
            $tbl_project->proj_amount = $validatedData['projectAmountGross'];
            $tbl_project->po_number = $validatedData['poNumber'] ?? null;
            $tbl_project->so_number = $validatedData['soNumber'] ?? null;
            $tbl_project->ft_number = $validatedData['ftNumber'] ?? null;
            $tbl_project->special_instruction = $validatedData['specialInstruction'] ?? null;
            $tbl_project->reseller = $validatedData['resellers'] ?? null;
            $tbl_project->rs_contact = $validatedData['resellers_Contact'] ?? null;
            $tbl_project->rs_email = $validatedData['resellerPhoneEmail'] ?? null;
            $tbl_project->endUser = $validatedData['endUser'] ?? null;
            $tbl_project->eu_contact = $validatedData['endUserContactNumber'] ?? null;
            $tbl_project->eu_email = $validatedData['endUserPhoneEmail'] ?? null;
            $tbl_project->eu_location = $validatedData['endUserLocation'] ?? null;
            $tbl_project->status = $validatedData['status'] ?? null;
            $tbl_project->creator_email = $validatedData['email'] ?? null;
            $tbl_project->pm_email = $projectManagerEmail ?? null;
            $tbl_project->created_date = $validatedData['created_date'] ?? null;


            // dd($request->all());
            $tbl_project->save();

            if ($cashAdvance !== null || $cashAdvance === 0) {
                $cashValue = new tbl_cashAdvance();
                $cashValue->project_id = $tbl_project->id;
                $cashValue->cash_advance = $cashAdvance;

                // Attempt to save the record
                if ($cashValue->save()) {
                    // Record saved successfully
                    echo "Record saved successfully!";
                } else {
                    // Error occurred while saving the record
                    echo "Error: " . $cashValue->getError();
                }
            }

            if (
                is_array($teamMembers) && is_array($teamMembersEmailArray) && is_array($teamMembersDateAssigned) &&
                count($teamMembers) === count($teamMembersEmailArray) && count($teamMembers) === count($teamMembersDateAssigned)
            ) {
                // Iterate over the array of engineers' names
                for ($i = 0; $i < count($teamMembers); $i++) {
                    $pm_engineer = new tbl_projectMember();
                    $pm_engineer->project_id = $tbl_project->id; // Set the foreign key to the id of the newly created activity report
                    $pm_engineer->eng_email = $teamMembersEmailArray[$i]; // Set the engineer's email
                    $pm_engineer->eng_name = $teamMembers[$i]; // Set the engineer's name
                    $pm_engineer->date_assigned = $teamMembersDateAssigned[$i]; // Set the date assigned
                    $pm_engineer->save();
                }
            }

            // Retrieve the uploaded file
            $file = $request->file('implementationSupportingDocument');

            // Check if a file has been uploaded
            if ($file) {
                // Generate a unique filename
                $filename = uniqid() . '_' . $file->getClientOriginalName();

                // Specify the destination path
                $destinationPath = storage_path('app/public/uploads');

                // Move the uploaded file to the destination path
                $file->move($destinationPath, $filename);

                // Save the file path to the database
                $imageModel = new tbl_proj_attachment;
                $imageModel->proj_id = $tbl_project->id;
                $imageModel->attachment = $filename;
                $imageModel->save();
            } else {
                // Handle the case where no file has been uploaded
                // For example, you can display a message to the user or perform other actions
                // Here, we're setting a default value for the filename
                $filename = null;

                // You can also display a message to the user if needed
                // For example:
                // return redirect()->back()->with('error', 'No file uploaded.');
            }

            return redirect()->route('tab-isupport-service.implementation.index')->with('success', 'New Project created successfully');
        } catch (ValidationException $e) {
            // Handle validation errors
            dd($e->getMessage());
        }
    }

    public function projectSignOffModal()
    {
        return view('tab-isupport-service.project-sign-off.project-signoff-modal');
    }

    public function editProjectSignoffModal(Request $request)
    {
        // Validate the incoming request data
        $request->validate([
            'reseller_input' => 'required',
            'endUser_input' => 'required',
            'Deliverables_Input' => 'required',
        ]);

        $id = $request->input('project_id');
        try {
            // Retrieve the existing record from the primary table (tbl_project_list)
            $project_list = tbl_project_list::findOrFail($id);

            // Retrieve the existing record from the project sign off table (tbl_projectSignOff)
            $project_signoff = tbl_projectSignOff::where('project_id', $id)->firstOrFail();

            // Check if the submitted data is different from the existing data
            if (
                $project_list->reseller != $request->input('reseller_input') ||
                $project_list->endUser != $request->input('endUser_input') ||
                $project_signoff->deliverables != $request->input('Deliverables_Input')
            ) {

                // Update the attributes of the existing record in tbl_project_list
                $project_list->update([
                    'reseller' => $request->input('reseller_input'),
                    'endUser' => $request->input('endUser_input'),
                ]);

                // Update the attributes of the existing record in tbl_projectSignOff
                $project_signoff->update([
                    'deliverables' => $request->input('Deliverables_Input'),
                ]);

                // Return a success response for AJAX requests
                return response()->json(['message' => 'Project sign-off updated successfully']);
            } else {
                // Return a response indicating that there were no changes
                return response()->json(['message' => 'No changes were made']);
            }
        } catch (ValidationException $e) {
            // Handle validation errors
            return response()->json(['error' => $e->errors()], 422);
        } catch (\Exception $e) {
            // Handle any other exceptions
            return response()->json(['error' => 'An error occurred while updating the project sign-off'], 500);
        }
    }

    public function getTotalMandaysUsed(Request $request)
    {
        $engineers = $request->input('engineers');
        $projectId = $request->input('projectId');

        // Ensure engineers and project IDs are arrays
        $engineerNames = is_array($engineers) ? $engineers : [$engineers];
        $projectIds = is_array($projectId) ? $projectId : [$projectId];

        $totalMandaysAll = 0;
        $engineerMandays = [];

        $getTotalManday = tbl_activityReport::with('projectname', 'MandayEngr', 'MandaytimeFrom', 'MandaytimeTo')
            ->select(
                'ar_id',
                'ar_project',
                'ar_timeExited',
                'ar_timeReported'
            )

            ->when(!empty($engineerNames), function ($query) use ($engineerNames) {
                $query->whereHas('MandayEngr', function ($subquery) use ($engineerNames) {
                    $subquery->whereIn('engr_name', $engineerNames);
                });
            })

            ->when(!empty($projectIds), function ($query) use ($projectIds) {
                $query->whereIn('ar_project', $projectIds);
            })
            ->get();


        foreach ($getTotalManday as $manday) {
            if (isset($manday->MandaytimeFrom) && isset($manday->MandaytimeTo)) {
                $MandaytimeFrom = $manday->MandaytimeFrom->key_timestamp;
                $MandaytimeTo = $manday->MandaytimeTo->key_timestamp;

                $MandaytimeFrom = strval($MandaytimeFrom);
                $MandaytimeTo = strval($MandaytimeTo);

                $durationInHours = (strtotime($MandaytimeTo) - strtotime($MandaytimeFrom)) / (60 * 60);

                // Calculate the duration in days
                $manday->durationInDays = $durationInHours / 8;

                // Add durationInDays to respective engineer's mandays
                $engineerName = $manday->MandayEngr->engr_name;
                if (!isset($engineerMandays[$engineerName])) {
                    $engineerMandays[$engineerName] = 0;
                }
                $engineerMandays[$engineerName] += $manday->durationInDays;

                // Add durationInDays to total mandays for all engineers
                $totalMandaysAll += $manday->durationInDays;
            }
        }

        // Create a new property to store the total mandays for all engineers
        $getTotalManday->totalMandaysAll = $totalMandaysAll;

        // Add a property to store the total mandays for each engineer
        $getTotalManday->engineerMandays = $engineerMandays;

        // Return the response in JSON format
        return response()->json([
            'totalMandaysAll' => $totalMandaysAll,
            'engineerMandays' => $engineerMandays,
        ]);
    }

    public function getMandayRefNo(Request $request)
    {
        $projectId = $request->input('projectId');
    
        // Ensure project ID is an array
        $projectIds = is_array($projectId) ? $projectId : [$projectId];
    
        // Fetch relevant columns based on project IDs
        $getMandayRef = tbl_activityReport::whereIn('ar_project', $projectIds)
            ->get([
                'ar_refNo', 
                'ar_report', 
                'ar_status', 
                'ar_requester', 
                'ar_date_filed', 
                'ar_date_needed', 
                'ar_activity', 
                'ar_instruction', 
                'ar_resellers', 
                'ar_resellers_contact', 
                'ar_resellers_phoneEmail', 
                'ar_endUser', 
                'ar_endUser_contact',
                'ar_endUser_loc', 
                'ar_endUser_phoneEmail', 
                'ar_activityDate', 
                'ar_timeReported', 
                'ar_timeExited', 
                'ar_productLine', 
                'ar_productCode', 
                'ar_timeExpected', 
                'ar_venue', 
                'ar_activityType', 
                'ar_program', 
                'ar_custRequirements', 
                'ar_activityDone',
                'ar_agreements', 
                'ar_targetDate', 
                'ar_details',
                'ar_sendCopyTo',
                'tbl_activityReport.ar_id',
                'ar_project'
            ]); 

            foreach ($getMandayRef as $activityReport) {
                // Fetch multiple values from the related tables in one query where possible
                $activityTypeName = tbl_activityType_list::where('type_id', $activityReport->ar_activityType)->value('type_name');
                $activityReport->ar_activityType = $activityTypeName; // Set the activity type name
                
                $activityReportName = tbl_report_list::where('report_id', $activityReport->ar_report)->value('report_name');
                $activityReport->ar_report = $activityReportName; // Set the report name
                
                $activityStatustName = tbl_status_list::where('status_id', $activityReport->ar_status)->value('status_name');
                $activityReport->ar_status = $activityStatustName; // Set the status name
                
                $programsName = tbl_program_list::where('program_id', $activityReport->ar_program)->value('program_name');
                $activityReport->ar_program = $programsName; // Set the program name
            
                // Fetch time values from the time list
                $times = tbl_time_list::whereIn('key_id', [
                    $activityReport->ar_timeReported, 
                    $activityReport->ar_timeExpected, 
                    $activityReport->ar_timeExited
                ])->pluck('key_time', 'key_id');
            
                $activityReport->ar_timeReported = $times[$activityReport->ar_timeReported] ?? null;
                $activityReport->ar_timeExpected = $times[$activityReport->ar_timeExpected] ?? null;
                $activityReport->ar_timeExited = $times[$activityReport->ar_timeExited] ?? null;
            
                // Fetch related engineers and product lines
                $activityReport->engineers = tbl_engineers::where('engr_ar_id', $activityReport->ar_id)->pluck('engr_name');
                $activityReport->prod_engineers = tbl_prodEngineers::where('prodEngr_ar_id', $activityReport->ar_id)->pluck('prodEngr_name');
                $activityReport->product_line = tbl_productLine::where('ar_id', $activityReport->ar_id)->pluck('ProductLine');
            
                // Fetch project-related information
                $project = tbl_project_list::where('id', $activityReport->ar_project)
                    ->select('proj_name', 'proj_type_id')
                    ->first();
                
                if ($project) {
                    $activityReport->projectName = $project->proj_name;
            
                    $projectType = tbl_project_type_list::where('id', $project->proj_type_id)->value('name');
                    $activityReport->projectType = $projectType;
                }
            }
            
            
    
        return response()->json($getMandayRef);
    }
    
    


    public function paymentStatus(Request $request)
    {
        $projectId = $request->input('projectId');

        // Ensure project ID is an array
        $projectIds = is_array($projectId) ? $projectId : [$projectId];

        // Fetch payment status based on project IDs
        $paymentStatus = tbl_payment::whereIn('project_id', $projectIds)
            ->select('payment_status', 'updated_by', 'date') // Select payment_status, updated_by, and date
            ->get()
            ->map(function ($payment) {
                // Ensure the date is an integer before conversion
                if (is_numeric($payment->date)) {
                    // Convert the integer timestamp to 'Y-m-d' format
                    $payment->date = date('Y-m-d', $payment->date);
                } else {
                    // Handle cases where the date is not a valid timestamp
                    $payment->date = null;
                }
                return $payment;
            });

        return response()->json($paymentStatus);
    }


    /////////////////////////////////////////////////// Save Edit Project ////////////////////////////////////////////////

    public function saveEditProject(Request $request)
    {
        try {
            // Decode the JSON data
            $StoreData = json_decode($request->input('projectdata'), true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                throw new \Exception('Invalid JSON data');
            }

            $Project_id = $StoreData['projectId'];

            if (!$Project_id) {
                throw new \Exception('Project ID is missing');
            }

            // Find the existing project record by ID
            $ProjectSave = tbl_project_list::find($Project_id);

            if (!$ProjectSave) {
                throw new \Exception('Project not found');
            }

            // Update the project fields
            $ProjectSave->proj_code = $StoreData['projectCode'];
            $ProjectSave->proj_startDate = $StoreData['projectPeriodFrom'];
            $ProjectSave->proj_endDate = $StoreData['projectPeriodTo'];
            $ProjectSave->proj_name = $StoreData['projectName'];
            $ProjectSave->service_category = $StoreData['serviceCategory'];
            $ProjectSave->created_by = $StoreData['createdBy'];
            $ProjectSave->PM = $StoreData['projectManager'];
            $ProjectSave->business_unit = $StoreData['businessUnit'];
            $ProjectSave->business_unit_id = $StoreData['projectId'];
            $ProjectSave->product_line = $StoreData['productLine'];
            $ProjectSave->proj_type_id = $StoreData['projectType'];
            $ProjectSave->original_receipt = $StoreData['or'];
            $ProjectSave->inv = $StoreData['inv'];
            $ProjectSave->mbs = $StoreData['mbs'];
            $ProjectSave->manday = $StoreData['projectMandays'];
            $ProjectSave->proj_amount = $StoreData['projectAmountGross'];
            $ProjectSave->manday_cost = $StoreData['perMondayCost'];
            $ProjectSave->project_net = $StoreData['projectAmountNet'];
            $ProjectSave->po_number = $StoreData['poNumber'];
            $ProjectSave->so_number = $StoreData['soNumber'];
            $ProjectSave->ft_number = $StoreData['ftNumber'];
            $ProjectSave->special_instruction = $StoreData['specialInstruction'];
            $ProjectSave->reseller = $StoreData['resellers'];
            $ProjectSave->rs_contact = $StoreData['resellers_Contact'];
            $ProjectSave->rs_email = $StoreData['resellerPhoneEmail'];
            $ProjectSave->endUser = $StoreData['endUser'];
            $ProjectSave->eu_contact = $StoreData['endUserContactNumber'];
            $ProjectSave->eu_email = $StoreData['endUserPhoneEmail'];
            $ProjectSave->eu_location = $StoreData['endUserLocation'];
            $ProjectSave->status = $StoreData['status'] ?? null;
            $ProjectSave->creator_email = $StoreData['email'] ?? null;
            $ProjectSave->pm_email = $StoreData['pm_email'] ?? null;
            $ProjectSave->created_date = $StoreData['created_date'] ?? null;
            $ProjectSave->status = $StoreData['projectListStatus'];

            $ProjectSave->save();

            $projectDate = $ProjectSave->created_Date;

            // Find the existing project record by ID
            $cashadvance = tbl_cashAdvance::firstOrNew(['project_id' => $Project_id]);
            $cashadvance->project_id = $Project_id;
            $cashadvance->cash_advance = $StoreData['cashAdvance'];
            $cashadvance->save();

            // // Find the existing project record by ID
            $businessUnit = tbl_business_unit::firstOrNew(['id' => $Project_id]);
            $businessUnit->id = $Project_id;
            $businessUnit->business_unit = $StoreData['businessUnit'];
            $businessUnit->save();

            // Check if ref_date is set and convert it to an integer if possible
            $refDate = isset($StoreData['ref_date']) ? strtotime($StoreData['ref_date']) : null;

            // Find the existing project record by ID
            $paymentStatus = new tbl_payment();
            $paymentStatus->payment_status = $StoreData['payment_stat'];
            $paymentStatus->date = $refDate;
            $paymentStatus->project_id = $Project_id;
            $paymentStatus->updated_by = Auth::user()->name;
            $paymentStatus->save();            

            $Engineers = $StoreData['engineers'];

            if ($Engineers) {
                tbl_projectMember::where('project_id', $Project_id)->delete();
                // Fetch engineers from LDAP
                $ldapEngineers = LDAPEngineer::fetchFromLDAP();

                if (is_array($Engineers)) {
                    foreach ($Engineers as $engineerName) {
                        foreach ($ldapEngineers as $ldapEngineer) {
                            if ($ldapEngineer->fullName === trim($engineerName)) {
                                $projectMember = new tbl_projectMember();
                                $projectMember->eng_name = $ldapEngineer->fullName;
                                $projectMember->eng_email = $ldapEngineer->email;
                                $projectMember->project_id = $Project_id;
                                $projectMember->date_assigned = $projectDate;
                                $projectMember->save();
                            }
                        }
                    }
                } else {
                    Log::error("Error occurred while processing Engineers.");
                }
            } else {
                Log::error("No engineers data found in the request.");
            }


            return response()->json(['success' => true]);
        } catch (\Exception $e) {

            return response()->json(['success' => false, 'error' => $e->getMessage()]);
        }
    }

    public function IsupportAttachment(Request $request)
    {
        $files = $request->file('files');
        $project_id = $request->input('project_id');
    
        if ($files && count($files) > 0) {
            foreach ($files as $file) {
                // Generate a unique filename
                $filename = uniqid() . '_' . $file->getClientOriginalName();
    
                // Specify the destination path
                $destinationPath = public_path('uploads/Isupport-Attachments');
    
                // Move the uploaded file to the destination path
                $file->move($destinationPath, $filename);
    
                // Save the file path to the database
                $imageModel = new tbl_proj_attachment();
                $imageModel->proj_id = $project_id;
                $imageModel->attachment = $filename;
                $imageModel->save();
            }
    
            // Return success message
            return response()->json(['message' => 'Files saved successfully'], 200);
        } else {
            Log::error("Error in Saving Files");
            return response()->json(['error' => 'Error while uploading files'], 400);
        }
    }

    public function signOfftAttachment(Request $request)
    {
        $files = $request->file('files');
        $project_id = $request->input('project_id');
    
        if ($files && count($files) > 0) {
            foreach ($files as $file) {
                // Generate a unique filename
                $filename = uniqid() . '_' . $file->getClientOriginalName();
    
                // Specify the destination path
                $destinationPath = public_path('uploads/Sign-off-Attachments');
    
                // Move the uploaded file to the destination path
                $file->move($destinationPath, $filename);
    
                // Save the file path to the database
                $imageModel = new tbl_project_signoff_attachment();
                $imageModel->project_id = $project_id;
                $imageModel->attachment = $filename;
                $imageModel->save();
            }
    
            // Return success message
            return response()->json(['message' => 'Files saved successfully'], 200);
        } else {
            Log::error("Error in Saving Files");
            return response()->json(['error' => 'Error while uploading files'], 400);
        }
    }

    public function updateProjectStatus(Request $request)
    {
        // Validate the request
        $request->validate([
            'project_id' => 'required|exists:tbl_project_list,id', // Make sure the table name matches your database
            'status' => 'required|string'
        ]);
    
        // Find the project by ID
        $project = tbl_project_list::find($request->input('project_id'));
    
        if (!$project) {
            return response()->json(['message' => 'Project not found'], 404);
        }
    
        // Update the project status
        $project->status = $request->input('status');
        $project->save();
    
        return response()->json(['message' => 'Project status updated successfully']);
    }
    
    
}
