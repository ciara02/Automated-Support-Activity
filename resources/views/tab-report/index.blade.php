@extends('layouts.base')
@section('content')
@include('Modal.activity-report-modal')
    <!-- Include DataTables CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">

    <!-- Include DataTables Bootstrap 5 CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <!-- Include your custom CSS -->
    <link href="{{ asset('assets/tab-layout/stylebase.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/tab-report/report.css') }}" rel="stylesheet">
    <div class=" p-5">
        <div class="row d-flex flex-row justify-content-center align-items-center mt-3">

            <div class="col-2 d-flex p-2 align-items-center">
                <label class="pe-2"><b>From</b></label>
                <input type="date" class="form-control" name="StartDate" id="startDate" required />
            </div>
    
            <div class="col-2 d-flex p-2 align-items-center">
                <label class="pe-2"><b>To</b></label>
                <input type="date" class="form-control" name="EndDate" id="endDate" required />
            </div>
    
            <div class="col-2 d-flex p-2 align-items-center" id="projectcatDropdownContainer">
                <select class="form-control projcategory" id="projectcategorydropdown" data-bs-toggle="dropdown"
                    aria-haspopup="true" aria-expanded="false" required>
                    <option value="">--Select Project Category--</option>
                    <option value="DigiKnow">DigiKnow</option>\
                    <option value="DigiKnow Per Engineer">DigiKnow Per Engineer</option>
                    <option value="DigiKnow Per Product Line">DigiKnow Per Product Line</option>
                    <option value="Maintain Projects">Maintain Projects</option>
                    <option value="Ongoing Projects">Ongoing Projects</option>
                    <option value="Project Progress Report">Project Progress Report</option>
                    <option value="Solution Center">Solution Center</option>
                    <option value="Solution Center per Product Line">Solution Center per Product Line</option>
                    <option value="sTraCert">sTraCert</option>
                    <option value="Compiled Reports">Compiled Reports</option>
                </select>
            </div>

            <div class="col-2 d-flex p-2 align-items-center engineerDropdown" id="engineerDropdownContainer">
                <select class="form-control" id="engineername" name="engineers[]"></select>
            </div>            
    
            <div class="col-1 p-2" id="filterContainer">
                <button id="filterButton" class="btn btn-primary">Filter</button>
    
                <div id="loading" style="display: none;">
                    <div class="spinner-border text-dark" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
                
            </div>
        </div>
    
        <div class="mt-3 ps-3 pe-3">
                <!-- Click DataTable Row Modal -->
            <div class="modal fade" id="edit_datatable_row" tabindex="-1" aria-labelledby="edit_datatable_row" data-bs-toggle="modal" data-bs-target="#edit_datatable_row"
                aria-hidden="true">
                <div class="modal-dialog  modal-xl">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="edit_datatable_row"> Project/Opportunity Form</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="card" id="">
                                <div class="card-header">
                                    Edit Project
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-4 align-items-center gap-2 mb-2">
                                            <label for="project_code" class="form-label">Project Code</label>
                                            <input type="text" class="form-control" id="project_code" value=""
                                                required>
                                        </div>
    
                                        <div class="col-md-4  align-items-center gap-2 mb-2">
                                            <label for="project_name" class="form-label">Project Name:</label>
                                            <input type="text" class="form-control" id="project_name" value=""
                                                required readonly>
                                        </div>
                                        <div class="col-md-4  align-items-center gap-2 mb-2">
                                            <label for="validationServer10" class="form-label">Date Filed:</label>
                                            <input type="date" class="form-control" id="date_filed" value=""
                                                required>
                                        </div>
    
                                        <div class="col-md-4  align-items-center gap-2 mb-2">
                                            <label for="business_unit" class="form-label">Business Unit:</label>
                                            <input type="text" class="form-control" id="business_unit" value=""
                                                required>
                                        </div>
    
                                        <div class="col-md-4  align-items-center gap-2 mb-2">
                                            <label for="product_line" class="form-label">Product Line:</label>
                                            <input type="text" class="form-control" id="product_line" value=""
                                                required>
                                        </div>
    
                                        <div class="col-md-4  align-items-center gap-2 mb-2">
                                            <label for="serv_category" class="form-label">Service Category:</label>
                                            <input type="text" class="form-control" id="serv_category" value=""
                                                required>
                                        </div>
    
                                        <div class="col-md-4  align-items-center gap-2 mb-2">
                                            <label for="orig_receipt" class="form-label">OR:</label>
                                            <input type="text" class="form-control" id="orig_receipt" value=""
                                                required>
                                        </div>
    
                                        <div class="col-md-4  align-items-center gap-2 mb-2">
                                            <label for="inv" class="form-label">INV:</label>
                                            <input type="text" class="form-control" id="inv" value=""
                                                required>
                                        </div>
    
                                        <div class="col-md-4  align-items-center gap-2 mb-2">
                                            <label for="mbs" class="form-label">MBS:</label>
                                            <input type="text" class="form-control" id="mbs" value=""
                                                required>
                                        </div>
    
                                        <div class="col-md-4  align-items-center gap-2 mb-2">
                                            <label for="po" class="form-label">PO:</label>
                                            <input type="text" class="form-control" id="po" value=""
                                                required>
                                        </div>
    
                                        <div class="col-md-4  align-items-center gap-2 mb-2">
                                            <label for="so" class="form-label">SO:</label>
                                            <input type="text" class="form-control" id="so" value=""
                                                required>
                                        </div>
    
    
                                        <div class="col-md-4  align-items-center gap-2 mb-2">
                                            <label for="ft" class="form-label">FT:</label>
                                            <input type="text" class="form-control" id="ft" value=""
                                                required>
                                        </div>
    
    
                                        <div class="col-md-4  align-items-center gap-2 mb-2">
                                            <label for="start_date" class="form-label">Start Date:</label>
                                            <input type="date" class="form-control" id="start_date" value=""
                                                required>
                                        </div>
    
    
    
                                        <div class="col-md-4  align-items-center gap-2 mb-2">
                                            <label for="end_date" class="form-label">End Date:</label>
                                            <input type="date" class="form-control" id="end_date" value=""
                                                required>
                                        </div>
    
                                        <div class="col-md-4  align-items-center gap-2 mb-2">
                                            <label for="proj_amount" class="form-label">Project Amount:</label>
                                            <input type="text" class="form-control" id="proj_amount" value=""
                                                required>
                                        </div>
    
                                        <div class="col-md-4  align-items-center gap-2 mb-2">
                                            <label for="completed" class="form-label">Completed:</label>
                                            <input type="text" class="form-control" id="completed" value=""
                                                required>
                                        </div>
    
                                        <div class="col-md-4  align-items-center gap-2 mb-2">
                                            <label for="reseller" class="form-label">Reseller:</label>
                                            <input type="text" class="form-control" id="reseller" value=""
                                                required>
                                        </div>
    
                                        <div class="col-md-4  align-items-center gap-2 mb-2">
                                            <label for="end_user" class="form-label">End User:</label>
                                            <input type="text" class="form-control" id="end_user" value=""
                                                required>
                                        </div>
    
                                        <div class="col-md-4  align-items-center gap-2 mb-2">
                                            <label for="proj_manday" class="form-label">Project Manday:</label>
                                            <input type="text" class="form-control" id="proj_manday" value=""
                                                required>
                                        </div>
    
                                        <div class="col-md-4  align-items-center gap-2 mb-2">
                                            <label for="financial_status" class="form-label">Financial Status:</label>
                                            <input type="text" class="form-control" id="financial_status" value=""
                                                required>
                                        </div>
    
                                        <div class="col-md-4  align-items-center gap-2 mb-2">
                                            <label for="sign-off_status" class="form-label">Sign-off Status:</label>
                                            <input type="text" class="form-control" id="sign-off_status" value=""
                                                required>
                                        </div>
    
                                        <div class="col-md-12  align-items-center gap-2 mb-2">
                                            <label for="special_instruction" class="form-label">Special Instruction:</label>
                                            <textarea class="form-control" id="special_instruction" rows="3" required></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
    
                            <div class="card mt-2" id="EngrMandayForm">
                                <div class="card-header">
                                    Engineer
                                </div>
                                <div class="card-body">
                                    <div id="engineerInputsContainer" class="row">
                                        <!-- Dynamic engineer name fields will be appended here -->
                                    </div>
                                </div>
                            </div>
                            
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <button type="button" class="btn btn-primary">Edit</button>
                                <button type="button" class="btn btn-success">Save changes</button>
                            </div>
    
                        </div>
                    </div>
                </div>
            </div>
    
            <div class="row mt-4  cancel justify-content-start d-flex gap-2 mb-3">
                <a class="btn btn-success" href="#" style="width: fit-content" role="button">CSV</a>
                <a class="btn btn-success" href="#" style="width: fit-content" role="button">Excel</a>
                <a class="btn btn-success" href="#" style="width: fit-content" role="button">Print</a>
                <a class="btn btn-primary" href="#" id="newproj_opportunity" style="width: fit-content"
                    role="button">New Project/Opportunity</a>
            </div>
    
    
            <div class="table-responsive">
                <table id="project-table" class="cell-border table table-striped" style="width:100%">
    
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Project Name</th>
                            <th>Reference #</th>
                            <th>Engineer</th>
                            <th>Time Expected</th>
                            <th>From</th>
                            <th>To</th>

                            <th>Category</th>
                            <th>Activity Details</th>
                            <th>Program</th>
                            <th>Product Line</th>
                            <th>Product Code</th>
                            <th>Reseller</th>
                            <th>Reseller Contact</th>

                            <th>Reseller Email/Phone</th>
                            <th>EndUser</th>
                            <th>EndUser Contact</th>
                            <th>EndUser Location</th>
                            <th>EndUser Email/Phone</th>
                            <th>Customer Requirements</th>
                            <th>Participants & Position</th>

                            <th>Activity Done</th>
                            <th>Agreements</th>
                            <th>Target Date</th>
                            <th>Plan Details</th>
                            <th>Owner</th>
                            <th>Activity Type</th>
                            <th>Exam Title</th>

                            <th>Exam Name</th>
                            <th>Exam Take Status</th>
                            <th>Exam Score</th>
                            <th>Exam Type</th>
                            <th>Incentive Details</th>
                            <th>Incentive Amount</th>
                            <th>Incentive Status</th>

                            <th>Technology/Product Learned</th>
                            <th>Training Name</th> <!-- ar_trainingName -->
                            <th>Location</th> <!-- ar_location -->
                            <th>Speaker</th> <!-- ar_speakers -->
                            <th>MSI Project Name</th> <!-- ar_projName -->
                            <th>Compliance Percentage</th> <!-- ar_compPercent -->
                            <th>Perfect Attendance</th> <!-- ar_perfectAtt -->

                            <th>Memo Details</th> <!-- ar_memoDetails -->
                            <th>Memo Issued Date</th> <!-- ar_memoIssued -->
                            <th>Feedback on Engineer</th> <!-- ar_feedbackEngr -->
                            <th>Feedback Rating</th> <!-- ar_rating -->
                            <th>Product Model (POC)</th> <!-- ar_POCproductModel -->
                            <th>Asset/Code (POC)</th> <!-- ar_POCassetOrCode -->
                            <th>Start Date (POC)</th> <!-- ar_POCdateStart -->

                            <th>End Date (POC)</th> <!-- ar_POCdateEnd -->
                            <th>Topic (sTraCert)</th> <!-- ar_topic -->
                            <th>Start Date (sTraCert)</th> <!-- ar_dateStart -->
                            <th>End Date (sTraCert)</th> <!-- ar_dateEnd -->
                            <th>Venue</th> <!-- ar_venue -->
                            <th>Creator</th> <!--ar_requester -->
                            <th>Project Code</th> <!-- ar_project -->

                            <th>Status</th> <!-- status -->
                        </tr>
                    </thead>
    
                    <tbody>
                        @if (isset($projects))
                            @foreach ($projects as $project)
                                <tr>
                                    <td>{{ $project->ar_activityDate }}</td>
                                    <td>{{ optional($project->report_projectname)->proj_name }}</td>
                                    <td>{{ $project->ar_refNo  }}</td>
                                    <td>{{ optional($project->report_Engr)->engr_name}}</td>
                                    <td>{{ optional($project->report_timeExpected)->key_time  }}</td>
                                    <td>{{ optional($project->report_timeFrom)->key_time }}</td>
                                    <td>{{ optional($project->report_timeTo)->key_time }}</td>

                                    <td>{{ optional($project->report_category)->report_name }}</td>
                                    <td>{{ $project->ar_activity }}</td>
                                    <td>{{ optional($project->report_program)->program_name  }}</td>
                                    <td>{{ optional($project->report_productLines)->ProductLine  }}</td>
                                    <td>{{ optional($project->report_productLines)->ProductCode  }}</td>
                                    <td>{{ $project->ar_resellers }}</td>
                                    <td>{{ $project->ar_resellers_contact }}</td>
                                    
                                    <td>{{ $project->ar_resellers_phoneEmail}}</td>
                                    <td>{{ $project->ar_endUser}}</td>
                                    <td>{{ $project->ar_endUser_contact}}</td>
                                    <td>{{ $project->ar_endUser_loc}}</td>
                                    <td>{{ $project->ar_endUser_phoneEmail}}</td>
                                    <td>{{ $project->ar_custRequirements}}</td>
                                    <td>
                                        @if ($project->participant_position && $project->participant_position->isNotEmpty())
                                            {!! $project->participant_position->map(function ($item) {
                                                return $item['participant'] . ' - ' . $item['position'];
                                            })->implode('<br><br>') !!}
                                        @else
                                            
                                        @endif
                                    </td>
                                    
                                    <td>{{ $project->ar_activityDone}}</td>
                                    <td>{{ $project->ar_agreements}}</td>
                                    <td>{{ $project->ar_targetDate}}</td>
                                    <td>{{ $project->ar_details}}</td>
                                    <td>{{ $project->ar_owner}}</td>
                                    <td>{{ optional($project->report_activitytype)->type_name }}</td>
                                    <td>{{ $project->ar_title}}</td>
                                    
                                    <td>{{ $project->ar_examName}}</td>
                                    <td>{{ $project->ar_takeStatus}}</td>
                                    <td>{{ $project->ar_score}}</td>
                                    <td>{{ optional($project->report_examType)->exam_name}}</td>
                                    <td>{{ optional($project->report_incDetails)->incDetails_name}}</td>
                                    <td>{{ $project->ar_incAmount}}</td>
                                    <td>{{ optional($project->report_incStatus)->incStatus_name}}</td>
                                    
                                    <td>{{ $project->ar_prodLearned}}</td>
                                    <td>{{ $project->ar_trainingName}}</td>
                                    <td>{{ $project->ar_location}}</td>
                                    <td>{{ $project->ar_speakers}}</td>
                                    <td>{{ $project->ar_projname}}</td>
                                    <td>{{ $project->ar_compPercent}}</td>
                                    <td>{{ $project->ar_perfectAtt}}</td>
                                    
                                    <td>{{ $project->ar_memoDetails}}</td>
                                    <td>{{ $project->ar_memoIssued}}</td>
                                    <td>{{ $project->ar_feedbackEngr}}</td>
                                    <td>{{ $project->ar_rating}}</td>
                                    <td>{{ $project->ar_POCproductModel}}</td>
                                    <td>{{ $project->ar_POCassetOrCode}}</td>
                                    <td>{{ $project->ar_POCdateStart}}</td>
                                    
                                    <td>{{ $project->ar_POCdateEnd }}</td>
                                    <td>{{ $project->ar_topic }}</td>
                                    <td>{{ $project->ar_dateStart }}</td>
                                    <td>{{ $project->ar_dateEnd }}</td>
                                    <td>{{ $project->ar_venue }}</td>
                                    <td>{{ $project->ar_requester }}</td>
                                    <td>{{ optional($project->report_projectname)->proj_code }}</td>
                                    
                                    <td>{{ $project->ar_status }}</td>
                                </tr>
                            @endforeach
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
   



    <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4="
        crossorigin="anonymous"></script>

    <!-- Include DataTables JavaScript -->
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>

    <!-- Include DataTables Bootstrap 5 Integration -->
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <!-- Include your script.js file -->

    <script src="{{ asset('assets/tab-report/reportscript.js') }}"></script>

    <script src="{{ asset('assets/tab-report/compiledreport.js') }}"></script>
    <script src="{{ asset('assets/Modal/modal.js') }}"></script>
    <script src="{{ asset('assets/tab-activity/act-report-form-script.js') }}"></script>
    <script src="{{ asset('assets/template/forward.js') }}"></script>
@endsection
