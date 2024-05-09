@extends('layouts.base')
@section('content')
@include('Modal.activity-report-modal')
@include('Modal.quick-add-activity-modal')

    <!-- Include Bootstrap CSS -->
    <link rel="stylesheet" type="text/css"
        href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/css/bootstrap.min.css">

    <!-- Include DataTables CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">

    <!-- Include DataTables Bootstrap 5 CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">

    <!-- Include your custom CSS -->
    <link href="{{ asset('assets/tab-layout/stylebase.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/Modal/modal.css') }}" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <div class="allbody">
        <div class="mx-auto mt-3" style="width:90%">   
            @if (session()->has('success'))
            <div class="alert alert-success alert-dismissible" id="successAlert">
                {{ session()->get('success') }}
            </div>
            @endif
            </div>
       
        
            <div class="row d-flex flex-row justify-content-center align-items-center">

                <p class="title">ACTIVITY REPORTS</p>

                <div class="col-2 d-flex p-2 align-items-center">
                    <label class="pe-2"><b>From</b></label>
                    <input type="date" class="form-control" name="StartDate" id="startDate"  />
                </div>
        
                <div class="col-2 d-flex p-2 align-items-center">
                    <label class="pe-2"><b>To</b></label>
                    <input type="date" class="form-control" name="EndDate" id="endDate"  />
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




        <!-- Button trigger modal -->
        <button type="button" class="btn btn-primary mb-2" id="quick_add_activitybtn" data-bs-toggle="modal"
            data-bs-target="#add_quick_activity">
            Quick Add Activity
        </button>

        <!-- Modal -->


    {{-- <form  method="POST" action="{{ route('tab-quick-activity.store') }}" enctype="multipart/form-data">

            @csrf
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
                                        <label for="date" class="form-label">Date Filed:</label>
                                        <input type="text" class="form-control" id="date" name="quick_date_input"
                                        value="{{ now()->format('Y-m-d') }}"  required readonly>
                                    </div>


                                    <div class="col-md-4  align-items-center gap-2 mb-2">
                                        <label for="ref_no" class="form-label">References #:</label>
                                        <input type="text" class="form-control" id="ref_no"  name="quick_ref_input"
                                            readonly>
                                    </div>

                                    <div class="col-md-4 align-items-center gap-2 mb-2">
                                        <label for="quick_engineer" class="form-label">Engineer:</label>
                                        <small style="color: rgb(142, 142, 142);"><i>(Select Engineers)</i></small>
                                        <select class="form-control" id="quick_engineer" name="quick_engineer_Input[]" aria-describedby="quick_engineer" required>
                                            <!-- Your options here -->
                                        </select>
                                    </div>
                                    

                                    <div class="col-md-4 align-items-center gap-2 mb-2">
                                        <label for="from_time" class="form-label">Time Reported:</label>
                                        <select class="form-control quick_get_time" id="from_time" name="quick_from_input"  aria-describedby="from_time" required>
                                            <option selected disabled value="">--Select Time--</option>
                                        </select>
                                    </div>
                                    
                                    <div class="col-md-4 align-items-center gap-2 mb-2">
                                        <label for="to_time" class="form-label">Time Exited:</label>
                                        <select class="form-control quick_get_time" id="to_time" name="quick_to_input"  aria-describedby="to_time" required>
                                            <option selected disabled value="">--Select Time--</option>
                                        </select>
                                    </div>
                                    
                                    <div class="col-md-4  align-items-center gap-2 mb-2">
                                        <label for="quick_report_dropdown_Input" class="form-label">Category:</label>
                                            <select class="form-control act_dropdrown" id="reportDropdown" data-bs-toggle="dropdown"
                                                aria-haspopup="true" aria-expanded="false" name="quick_report_dropdown_Input"  aria-describedby="reportDropdown" required value=""> 
                                                <option disabled selected value="">--Select Report--</option>
                                                <option value="1">Support Request</option>
                                                <option value="2">iSupport Services</option>
                                                <option value="3">Client Calls</option>
                                                <option value="4">Internal Enablement</option>
                                                <option value="5">Partner Enablement/Recruitment</option>
                                                <option value="6">Supporting Activity</option>
                                                <option value="7">Skills Development</option>
                                                <option value="8">Others</option>
                                            </select>
                                    </div>

                                    <div class="col-md-4 align-items-center gap-2 mb-2">
                                        <label for="Act_Report_Activity_Type" class="form-label">Activity Type:</label>
                                        <select  class="form-control" id="Act_Report_Activity_Type" name="quick_activity_input" disabled aria-describedby="Act_Report_Activity_Type"
                                            value="" required>
                                            <option selected>--Select Activity Type--</option>
                                        </select>
                                    </div>

                                    <div class="col-md-4  align-items-center gap-2 mb-2">
                                        <label for="quick_product_line_select" class="form-label">Product Line:</label>
                                        <small style="color:rgb(142, 142, 142);"><i>(Select Product Lines)</i></small>
                                        <select type="text" class="form-control" id="quick_product_line_select" aria-describedby="prod_line"
                                            value="" required>
                                        </select>
                                    </div>

                                    <input type="hidden" id="quick_product_input" name="quick_product_input[]" >

                                    <input type="hidden" id="prod_code_input" multiple name="productCodes[]">
                                    
                                    <div class="col-md-4  align-items-center gap-2 mb-2">
                                        <label for="quick_details_input" class="form-label">Activity Details:</label>
                                        <textarea type="text" class="form-control" id="quick_details_input" name="quick_details_input" 
                                            value=""> </textarea>
                                    </div>

                                    <div class="col-md-4  align-items-center gap-2 mb-2">
                                        <label for="quick_reseller_input" class="form-label">Reseller:</label>
                                        <input type="text" class="form-control" id="quick_reseller_input" name="quick_reseller_input" required  aria-describedby="reseller"
                                            value="" >
                                    </div>

                                    <div class="col-md-4  align-items-center gap-2 mb-2">
                                        <label for="quick_venue_input" class="form-label">Venue:</label>
                                        <input type="text" class="form-control" id="quick_venue_input" name="quick_venue_input"
                                            value="" >
                                    </div>

                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="" style="margin-left:2%;">
                        <label for="" class="form-label"><strong>Status:</strong> Pending</label>
                        <input type="text" hidden class="form-control" id="Status" name="statusInput" value="1">   
                    </div> 
                    <div class="modal-footer"> 
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary" id="submit_button">Save changes</button>                        
                    </div>                                      
                </div>
            </div>
        </div>
    </form> --}}
    
        <div class="table-btn-container">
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
                    <th>Program</th>
                </tr>
            </thead>
            <tbody>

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
    <script src="{{ asset('assets/Modal/modal.js') }}"></script>

    <script src="{{ asset('assets/tab-activity/act-report-quickadd.js') }}"></script>
    <script src="{{ asset('assets/Modal/modal2.js') }}"></script>
    
    <!-- DataTables Buttons Extension -->
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.colVis.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/5.0.0-alpha1/js/bootstrap.bundle.min.js"></script>

@endsection
