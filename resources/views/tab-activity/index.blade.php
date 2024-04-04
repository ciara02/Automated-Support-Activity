@extends('layouts.base')
@section('content')
    <!-- Include Bootstrap CSS -->
    <link rel="stylesheet" type="text/css"
        href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/css/bootstrap.min.css">

    <!-- Include DataTables CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">

    <!-- Include DataTables Bootstrap 5 CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">

    <!-- Include your custom CSS -->
    <link href="{{ asset('assets/tab-layout/stylebase.css') }}" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <div class="allbody">

        <form id="searchMethod" method="GET" enctype="multipart/form-data" action="{{ route('tab-activity.search') }}">
            @csrf
            <div class="row d-flex flex-row justify-content-center align-items-center">

                <p class="title">ACTIVITY REPORTS</p>

                <div class="col-2 d-flex p-2 align-items-center">
                    <label class="pe-2"><b>From</b></label>
                    <input type="date" class="form-control" name="StartDate" id="dateFrom" />
                </div>

                <div class="col-2 d-flex p-2 align-items-center">
                    <label class="pe-2"><b>To</b></label>
                    <input type="date" class="form-control" name="EndDate" id="dateTo" />
                </div>

                <div class="col-2 d-flex p-2 align-items-center">
                    <select class="form-control" id="engineername" name="engineers[]"></select>
                </div>

                <div class="col-1 p-2" id="filterContainer">
                    <input type="submit" value="Filter" name="search" class="btn btn-primary" />

                    <div id="loading" style="display: none;">
                        <div class="spinner-border text-dark" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>


                </div>

            </div>

        </form>



        <!-- Button trigger modal -->
        <button type="button" class="btn btn-primary mb-2" id="quick_add_activitybtn" data-bs-toggle="modal"
            data-bs-target="#add_quick_activity">
            Quick Add Activity
        </button>

        <!-- Modal -->
        <div class="modal fade" id="add_quick_activity" tabindex="-1" aria-labelledby="add_quick_activity"
            aria-hidden="true">
            <div class="modal-dialog  modal-xl">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="add_quick_activity">Add Activity Form</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">


                        <div class="card" id="quick_addActivity">
                            <div class="card-header">
                                Quick Add Activity
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4 align-items-center gap-2 mb-2">
                                        <label for="validationServer10" class="form-label">Date:</label>
                                        <input type="date" class="form-control" id="validationServer10" value=""
                                            required>
                                    </div>


                                    <div class="col-md-4  align-items-center gap-2 mb-2">
                                        <label for="validationServer10" class="form-label">References #:</label>
                                        <input type="text" class="form-control" id="ref_no" value="" required
                                            readonly>
                                    </div>

                                    <div class="col-md-4  align-items-center gap-2 mb-2">
                                        <label for="validationServer10" class="form-label">Engineer:</label>
                                        <input type="text" class="form-control" id="validationServer10" value=""
                                            required readonly>
                                    </div>

                                    <div class="col-md-4  align-items-center gap-2 mb-2">
                                        <label for="validationServer10" class="form-label">From:</label>
                                        <input type="date" class="form-control" id="validationServer10" value=""
                                            required>
                                    </div>

                                    <div class="col-md-4  align-items-center gap-2 mb-2">
                                        <label for="validationServer10" class="form-label">To:</label>
                                        <input type="date" class="form-control" id="validationServer10"
                                            value="" required>
                                    </div>

                                    <div class="col-md-4  align-items-center gap-2 mb-2">
                                        <label for="validationServer10" class="form-label">Category:</label>
                                        <input type="text" class="form-control" id="validationServer10"
                                            value="" required readonly>
                                    </div>

                                    <div class="col-md-4  align-items-center gap-2 mb-2">
                                        <label for="validationServer10" class="form-label">Activity Type:</label>
                                        <input type="text" class="form-control" id="validationServer10"
                                            value="" required readonly>
                                    </div>

                                    <div class="col-md-4  align-items-center gap-2 mb-2">
                                        <label for="validationServer10" class="form-label">Product Line:</label>
                                        <input type="text" class="form-control" id="validationServer10"
                                            value="" required readonly>
                                    </div>

                                    <div class="col-md-4  align-items-center gap-2 mb-2">
                                        <label for="validationServer10" class="form-label">Activity Details:</label>
                                        <input type="text" class="form-control" id="validationServer10"
                                            value="" required readonly>
                                    </div>

                                    <div class="col-md-4  align-items-center gap-2 mb-2">
                                        <label for="validationServer10" class="form-label">Reseller:</label>
                                        <input type="text" class="form-control" id="validationServer10"
                                            value="" required readonly>
                                    </div>

                                    <div class="col-md-4  align-items-center gap-2 mb-2">
                                        <label for="validationServer10" class="form-label">Venue:</label>
                                        <input type="text" class="form-control" id="validationServer10"
                                            value="" required readonly>
                                    </div>

                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary">Save changes</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Display Modal -->
        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModal" aria-hidden="true">
            <div class="modal-dialog  modal-xl">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModal">Activity Report</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="Reports">
                    <p class="report" id="report_category">Report: <span class="report"></span></p>
                    <p class="status" id="report_status">Status: <span class="status"></span></p>
                    <p class="proj_name" id="project">Project Name: <span class="proj_name"></span></p>
                    <p class="proj_type" id="project_type">Project Type: <span class="proj_type"></span></p>
                     </div>

                    <div class="modal-body">
                        <div class="card " id="quick_addActivity1">
                            <div class="card-header">
                                Activity
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-12 align-items-center mb-2" class="activityForm" style="">
                                        <label for="validationServer10" class="form-label ">Activity:</label>
                                        <input type="text" class="form-control" class="activityinput" value=""
                                            required>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card mt-3" id="activity_details" style="">
                            <div class="card-header">
                                Activity Details
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4 d-flex align-items-center gap-2">
                                        <label for="validationServer10" class="form-label">Requester:</label>
                                        <input type="text" class="form-control" id="validationServer10"
                                            value="{{ Auth::user()->name }}" required readonly>
                                    </div>


                                    <div class="col-md-4 d-flex align-items-center gap-2">
                                        <label for="engineers" class="form-label">Product Engineers Only:</label>
                                        <select class="form-control" id="engineers" name="engineers" multiple="multiple"
                                            required></select>
                                    </div>

                                    <div class="col-md-4 d-flex align-items-center gap-2">
                                        <label for="validationServer12" class="form-label">Date Filed:</label>
                                        <input type="text" class="form-control" id="validationServer12"
                                            value="{{ now()->format('Y-m-d') }}" required readonly>
                                    </div>

                                    <div class="col-md-4 d-flex align-items-center gap-2 mt-2">
                                        <label for="validationServer12" class="form-label">Activity:</label>
                                        <input type="text" class="form-control" id="validationServer12"
                                            placeholder="" value="" required>
                                    </div>

                                    <div class="col-md-4 d-flex align-items-center gap-2">
                                        <label for="validationServer12" class="form-label">Copy To:</label>
                                        <input type="text" class="form-control" id="validationServer12"
                                            placeholder="" value="" required>
                                    </div>

                                    <div class="col-md-4 d-flex align-items-center gap-2 mt-2">
                                        <label for="validationServer12" class="form-label">Date Needed:</label>
                                        <input type="date" class="form-control" id="validationServer12"
                                            placeholder="" value="" required>
                                    </div>

                                    <div class="col-md-8 d-flex align-items-center gap-2 mt-2">
                                        <label for="validationServer12" class="form-label">Special Instruction:</label>
                                        <textarea class="form-control" id="exampleFormControlTextarea1" rows="3"></textarea>
                                    </div>

                                    <div class="col-md-4 d-flex align-items-center gap-2 mt-2">
                                        <label for="Ref_No" class="form-label">Reference Number:</label>

                                        <input type="text" class="form-control" id="Ref_No"
                                            placeholder="" value="" required readonly>
                                    </div>

                                </div>
                            </div>
                        </div>


                        <div class="card mt-3" id="Contract_Details">
                            <div class="card-header">
                                Contract Details
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4 d-flex align-items-center gap-2">
                                        <label for="validationServer10" class="form-label">Resellers:</label>
                                        <input type="text" class="form-control" id="validationServer10"
                                            value="" required>
                                    </div>

                                    <div class="col-md-4 d-flex align-items-center gap-2">
                                        <label for="validationServer11" class="form-label">Resellers Contact #:</label>
                                        <input type="text" class="form-control" id="validationServer11"
                                            value="" required>
                                    </div>

                                    <div class="col-md-4 d-flex align-items-center gap-2">
                                        <label for="validationServer12" class="form-label">Resellers Email:</label>
                                        <input type="text" class="form-control" id="validationServer12"
                                            value="" required>
                                    </div>

                                    <div class="col-md-4 d-flex align-items-center gap-2 mt-2">
                                        <label for="validationServer12" class="form-label">End User:</label>
                                        <input type="text" class="form-control" id="validationServer12"
                                            placeholder="" value="" required>
                                    </div>

                                    <div class="col-md-4 d-flex align-items-center gap-2 mt-2">
                                        <label for="validationServer12" class="form-label">End User Contact #:</label>
                                        <input type="text" class="form-control" id="validationServer12"
                                            placeholder="" value="" required>
                                    </div>

                                    <div class="col-md-4 d-flex align-items-center gap-2 mt-2">
                                        <label for="validationServer12" class="form-label">End User Email:</label>
                                        <input type="text" class="form-control" id="validationServer12"
                                            placeholder="" value="" required>
                                    </div>

                                    <div class="col-md-12 d-flex align-items-center gap-2 mt-2">
                                        <label for="validationServer12" class="form-label">End User Location:</label>
                                        <input type="text" class="form-control" id="validationServer12"
                                            placeholder="" value="" required>
                                    </div>

                                </div>
                            </div>
                        </div>


                        <div class="card mt-3" id="Act_summary_report">
                            <div class="card-header">
                                Activity Summary Report
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4 d-flex align-items-center gap-2">
                                        <label for="validationServer10" class="form-label">Activity Date:</label>
                                        <input type="text" class="form-control" id="validationServer10"
                                            value="{{ now()->format('Y-m-d') }}" readonly required>
                                    </div>

                                    <div class="col-md-4 d-flex align-items-center gap-2">
                                        <label for="validationServer04" class="form-label">Activity Type:</label>
                                        <select class="form-select" id="validationServer04"
                                            aria-describedby="validationServer04Feedback" required>
                                            <option selected disabled value="">Choose</option>
                                            <option>Partner Recruitment/Enablement</option>
                                            <option>iSupport Demand Gen</option>
                                            <option>iSupport Delivery</option>
                                        </select>
                                    </div>

                                    <div class="col-md-4 d-flex align-items-center gap-2">
                                        <label for="validationServer04" class="form-label">Program:</label>
                                        <select class="form-select" id="validationServer04"
                                            aria-describedby="validationServer04Feedback" required>
                                            <option selected disabled value="">Choose</option>
                                            <option>1</option>
                                            <option>2</option>
                                        </select>
                                    </div>


                                    <div class="col-md-4 d-flex align-items-center gap-2  mt-2">
                                        <label for="product_line" class="form-label">Product Line:</label>
                                        <input type="text" class="form-control" id="product_line" placeholder=""
                                            value="" required>
                                    </div>

                                    <div class="col-md-4 d-flex align-items-center gap-2  mt-2">
                                        <label for="prod_code" class="form-label">Product Code:</label>
                                        <input type="text" class="form-control" id="prod_code" placeholder=""
                                            value="" required disabled>
                                    </div>

                                    <div class="col-md-4 d-flex align-items-center gap-2  mt-2">
                                        <label for="time_expected" class="form-label">Time Expected From Client:</label>
                                        <select class="form-select get_time" id="time_expected"
                                            aria-describedby="time_expected" required>

                                        </select>
                                    </div>


                                    <div class="col-md-4 d-flex align-items-center gap-2  mt-2">
                                        <label for="time_reported" class="form-label">Time Reported to Client:</label>
                                        <select class="form-select get_time" id="time_reported"
                                            aria-describedby="time_reported" required>


                                        </select>
                                    </div>


                                    <div class="col-md-4 d-flex align-items-center gap-2  mt-2">
                                        <label for="time_exited" class="form-label">Time Exited From Client:</label>
                                        <select class="form-select get_time" id="time_exited"
                                            aria-describedby="time_exited" required>

                                        </select>
                                    </div>

                                    <div class="col-md-4 d-flex align-items-center gap-2  mt-2">
                                        <label for="venue" class="form-label">Venue:</label>
                                        <input type="text" class="form-control" id="venue" placeholder=""
                                            value="" required>
                                    </div>

                                    <div class="col-md-4 d-flex align-items-center gap-2  mt-2">
                                        <label for="validationServer04" class="form-label">Engineer:</label>
                                        <select class="form-select" id="validationServer04"
                                            aria-describedby="validationServer04Feedback" required>
                                            <option selected disabled value="">Choose</option>
                                            <option>1</option>
                                            <option>2</option>
                                        </select>
                                    </div>

                                    <div class="col-md-8 d-flex align-items-center gap-2  mt-2">
                                        <label for="validationServer12" class="form-label">Send Copy To:</label>
                                        <input type="text" class="form-control" id="validationServer12"
                                            placeholder="Enter email addresses separated by comma, for internal and external contacts"
                                            value="" required>
                                    </div>

                                </div>
                            </div>
                        </div>

                        {{-- ------------------------------------------------------------------------------------------ --}}

                        <div class="card mt-3" id="Participant_Position">
                            <div class="card-header">
                                Participants and Positions
                            </div>
                        
                            <div class="card-body mt-3">
                                <div class="row cloned-new-fields">
                                    <div class="col-md-5">
                                        <div class="participant-container mb-3">
                                            <label for="validationServer12" class="form-label">Participant:</label>
                                            <div class="input-group">
                                                <input type="text" class="form-control email-input" placeholder="Enter Participant" value="" required>
                                            </div>
                                        </div>
                                    </div>
                        
                                    <div class="col-md-5">
                                        <div class="position-container mb-3">
                                            <label for="validationServer12" class="form-label">Position:</label>
                                            <div class="input-group">
                                                <input type="text" class="form-control email-input" placeholder="Enter Position" value="" required>
                                            </div>
                                        </div>
                                    </div>
                        
                                    <div class="col-md-2 d-flex justify-content-center align-items-center gap-2 lower-buttons">
                                        <button class="btn btn-success add-new-field" type="button" style="width: 100px; height:50px !important;">Add</button>
                                        <button class="btn btn-danger remove-new-field" type="button" style="display: none; width: 100px; height:50px !important;">Remove</button>
                                    </div>
                                    
                                </div>
                            </div>
                        </div>

                        

                        <div class="card mt-3" id="customer_requirements">
                            <div class="card-header">
                                I. Customer Requirements
                            </div>
            
                            <div class="card-body">
                                <div class="row">
                                    <div class="form-group">
                                        <label for="exampleFormControlTextarea1"> Enter Customer Requirements:</label>
                                        <textarea class="form-control" id="exampleFormControlTextarea1" rows="3"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card mt-3" id="Activity_Done">
                            <div class="card-header">
                                II. Activity Done
                            </div>
            
                            <div class="card-body">
                                <div class="row">
                                    <div class="form-group">
                                        <label for="exampleFormControlTextarea1"> Enter Activity:</label>
                                        <textarea class="form-control" id="exampleFormControlTextarea1" rows="3"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
            
                        <div class="card mt-3" id="Agreements">
                            <div class="card-header">
                                III. Agreements
                            </div>
            
                            <div class="card-body">
                                <div class="row">
                                    <div class="form-group">
                                        <label for="exampleFormControlTextarea1"> Enter Agreements:</label>
                                        <textarea class="form-control" id="exampleFormControlTextarea1" rows="3"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
            
                        <div class="card mt-3" id="action_plan_recommendation">
                            <div class="card-header">IV. Action Plan / Recommendation</div>
                            <div class="card-body">
                                <div class="row cloned-action-plan-recommendation">
                                    <!-- Starting Date -->
                                    <div class="col-md-3">
                                        <div class="participant-container mb-3">
                                            <label class="form-label">Starting Date:</label>
                                            <div class="input-group">
                                                <input type="text" class="form-control" placeholder="Enter Starting Date" value="" required>
                                            </div>
                                        </div>
                                    </div>
                        
                                    <!-- Details -->
                                    <div class="col-md-4">
                                        <div class="position-container mb-3">
                                            <label class="form-label">Details:</label>
                                            <div class="input-group">
                                                <input type="text" class="form-control" placeholder="Enter Details" value="" required>
                                            </div>
                                        </div>
                                    </div>
                        
                                    <!-- Owner -->
                                    <div class="col-md-3">
                                        <div class="position-container mb-3">
                                            <label class="form-label">Owner:</label>
                                            <div class="input-group">
                                                <input type="text" class="form-control" placeholder="Enter Owner" value="" required>
                                            </div>
                                        </div>
                                    </div>
                        
                                    <!-- Add/Remove Buttons -->
                                    <div class="col-md-2 d-flex justify-content-center align-items-center gap-2 lower-buttons">
                                        <button class="btn btn-success add-field" type="button" style="width: 100px; height:50px !important;">Add</button>
                                        <button class="btn btn-danger remove-field" type="button" style="width: 100px; height:50px !important;">Remove</button>
                                    </div>

                                </div>
                            </div>
                        </div>
                        
                        <div class=" mt-3 mb-3 row input-note  align-items-center" id="Attachment mt-3">
        
                            <div class="col-md-5">
                                <div class="input-group">
                                    <input type="file" class="form-control" id="inputGroupFile04"
                                        aria-describedby="inputGroupFileAddon04" aria-label="Upload">
                                </div>
                            </div>
            
                            <div class="col-md-5">
                                    <small class="text">Note: The file should be less than 10MB.</small>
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

        <div class="table-btn-container">
            {{-- <a class="btn btn-success" href="#" style="width: fit-content" role="button">CSV</a> --}}
            <a class="btn btn-success btn-print disabled" href="" role="button" target="_blank">Print</a>
            <a class="btn btn-success" href="{{ route('tab-activity.create') }}" role="button">New Activity</a>
        </div>

        <table id="datatable1" class="table table-striped" style="width:100%">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Reference #</th>
                    <th>Engineer</th>
                    <th>From</th>
                    <th>To</th>
                    <th>Category</th>
                    <th>Activity Type</th>
                    <th>Product Line</th>
                    <th>Activity Details</th>
                    <th>Reseller</th>
                    <th>Venue</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>


                @if (isset($act_report))
                    @foreach ($act_report as $act_reports)
                        <tr>
                            <td>{{ $act_reports->ar_activityDate }}</td>
                            <td>{{ $act_reports->ar_refNo }}</td>
                            <td>{{ optional($act_reports->act_reportEngr)->engr_name }}</td>
                            <td>{{ optional($act_reports->timeFrom)->key_time }}</td>
                            <td>{{ optional($act_reports->timeTo)->key_time }}</td>
                            <td>{{ optional($act_reports->category)->report_name }}</td>
                            <td>{{ optional($act_reports->activitytype)->type_name }}</td>
                            <td>{{ optional($act_reports->prod_line)->ProductLine }}</td>
                            <td>{{ $act_reports->ar_activity }}</td>
                            <td>{{ $act_reports->ar_resellers }}</td>
                            <td>{{ $act_reports->ar_venue }}</td>
                            <td>{{ optional($act_reports->statustype)->status_name }}</td>
                        </tr>
                    @endforeach
                @endif
                {{-- ==================================================================== --}}
            </tbody>
        </table>
    </div>
    @if ($errors->any())
        <script>
            window.alert("{{ $errors->first('message') }}");
        </script>
    @endif
    <!-- Include jQuery before other scripts -->
    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>

    <!-- Include DataTables JavaScript -->
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>

    <!-- Include DataTables Bootstrap 5 Integration -->
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <!-- Include your script.js file -->
    <script src="{{ asset('assets/tab-activity/act-report-engr-script.js') }}"></script>
    <script src="{{ asset('assets/tab-activity/script.js') }}"></script>
    <script src="{{ asset('assets/tab-activity/date-filter-script.js') }}"></script>
    <script src="{{ asset('assets/tab-activity/act-report-form-script.js') }}"></script>

    <!-- DataTables Buttons Extension -->
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.colVis.min.js"></script>
@endsection
