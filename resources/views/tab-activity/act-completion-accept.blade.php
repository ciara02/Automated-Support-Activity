@extends('layouts.base')
@section('content')
    <!-- Include DataTables CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">

    <!-- Include DataTables Bootstrap 5 CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">

    {{-- Select2 CDN --}}
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <!-- Include your custom CSS -->
    <link href="{{ asset('assets/tab-layout/stylebase.css') }}" rel="stylesheet">

    <div class="allbody">
        <form id="searchMethod" method="get" enctype="multipart/form-data"
            action="{{ route('act-completion-accept.search') }}" style="margin-top: 20px; ">

            <div class="row d-flex flex-row justify-content-center align-items-center">

                <p class="title">ACTIVITY COMPLETION ACCEPTANCE</p>

                <div class="col-2 d-flex p-2 align-items-center">
                    <label class="pe-2"><b>From</b></label>
                    <input type="date" class="form-control" name="StartDate" id="dateFrom" value="{{ request('StartDate') }}" />
                </div>

                <div class="col-2 d-flex p-2 align-items-center">
                    <label class="pe-2"><b>To</b></label>
                    <input type="date" class="form-control" name="EndDate" id="dateTo" value="{{ request('EndDate') }}" />
                </div>

                <div class="col-2 d-flex p-2 align-items-center">
                    <select class="form-control" id="engineername" name="engineers[]" ></select>
                </div>

                <div class="col-1 p-2">
                    <input type="submit" value="Filter" name="search" class="btn btn-primary" />
                </div>

            </div>
        </form>

        <div class="table-btn-container">
            @if (request()->has('engineers') || request()->has('StartDate') || request()->has('EndDate'))
                @php
                    // set values initially to null, incase if not all are provided.
                    $engineers = null;
                    $StartDate = null;
                    $EndDate = null;
                    
                    $engineers = request('engineers');
                    $StartDate = request('StartDate');
                    $EndDate = request('EndDate');

                    if($engineers !== null ) {
                        $engineers = implode(', ', $engineers);
                    }

                    $printUrl =
                        '/tab-activity/act-completion-accept-print/?engineers=' .
                        urlencode($engineers) .
                        '&StartDate=' .
                        urlencode($StartDate) .
                        '&EndDate=' .
                        urlencode($EndDate);
                @endphp
                <a class="btn btn-success" href="{{ $printUrl }}" role="button" target="_blank">Print</a>
            @else
                <a class="btn btn-success disabled" href="#" role="button">Print</a>
            @endif
        </div>

        <table id="activity-accept-table" class="table table-striped" style="width:100%">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Engineer</th>
                    <th>Activity Reference #</th>
                    <th>Activity Details</th>
                    <th>Reseller</th>
                    <th>End User</th>
                    <th>Category</th>
                    <th>Activity Type</th>
                    <th>Product Line</th>
                    <th>Status</th>
                    <th>Created By</th>
                    <th>Project Name</th>
                    <th>Reseller Contact</th>
                    <th>End User Contact</th>
                    <th>Date Created</th>
                    <th>Activity Done</th>
                    <th>Approver Name</th>
                </tr>
            </thead>
            <tbody>
                @if (isset($reports))
                    @foreach ($reports as $report)
                        <tr>
                            <td>{{ $report->ar_activityDate }}</td>
                            <td>{{ optional($report->ActCompletionEngr)->engr_name }}</td>
                            <td>{{ $report->ar_refNo }}</td>
                            <td>{{ $report->ar_activity }}</td>
                            <td>{{ $report->ar_resellers }}</td>
                            <td>{{ $report->ar_endUser }}</td>
                            <td>{{ optional($report->ActCompletioncategory)->report_name }}</td>
                            <td>{{ optional($report->ActCompletionActivityType)->type_name }}</td>
                            <td>{{ optional($report->ActCompletionproductLines)->ProductLine }}</td>
                            <td>{{ optional($report->ActCompletionStatus)->aa_status }}</td>
                            <td>{{ optional($report->ActCompletionStatus)->aa_created_by }}</td>
                            <td>{{ optional($report->ActCompletionProjectList)->proj_name }}</td>
                            <td>{{ optional($report->ActCompletionProjectList)->rs_contact }}</td>
                            <td>{{ optional($report->ActCompletionProjectList)->eu_contact }}</td>
                            <td>
                                {{ optional($report->ActCompletionStatus)->aa_date_created ? date('Y-m-d', strtotime(optional($report->ActCompletionStatus)->aa_date_created)) : '' }}
                            </td>
                            <td style="line-height: 1;">{!! nl2br(e(str_replace('<br />', "\n", $report->ar_activityDone))) !!}</td>

                            <td>{{ optional($report->ActCompletionStatus->Approval)->aaa_name }}</td>
                        </tr>
                    @endforeach
                @endif
            </tbody>
        </table>

        <!-- Click DataTable Row Modal -->
        <div class="modal fade" id="edit_datatable_row" tabindex="-1" aria-labelledby="edit_datatable_row" aria-hidden="true">
            <div class="modal-dialog  modal-xl">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="edit_datatable_row"> ACTIVITY COMPLETION ACCEPTANCE </h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="card" id="quick_addActivity">
                            <div class="card-header">
                                Activity Summary Report Completion Acceptance
                            </div>
                            <div class="card-body">
                                <div class="row">
    
                                    <div class="col-md-4 d-flex align-items-center gap-2">
                                        <label for="refno" class="form-label">Reference No:</label>
                                        <input type="text" class="form-control" id="refno" required>
                                    </div>
    
                                    <div class="col-md-4 d-flex align-items-center gap-2">
                                        <label for="date" class="form-label">Date Created:</label>
                                        <input type="text" class="form-control" id="date" required>
                                    </div>
    
                                    <div class="col-md-4 d-flex align-items-center gap-2  mt-2">
                                        <label for="created_by" class="form-label">Created By:</label>
                                        <input type="text" class="form-control" id="created_by" placeholder=""
                                            value="" required>
                                    </div>
    
                                    <div class="col-md-4 d-flex align-items-center gap-2  mt-2">
                                        <label for="Proj_Name" class="form-label">Project Name:</label>
                                        <input type="text" class="form-control" id="Proj_Name" placeholder="" value=""
                                            required>
                                    </div>
    
                                    <div class="col-md-4 d-flex align-items-center gap-2  mt-2">
                                        <label for="reseller" class="form-label">Reseller:</label>
                                        <input type="text" class="form-control" id="reseller" placeholder="" value=""
                                            required>
                                    </div>
    
                                    <div class="col-md-4 d-flex align-items-center gap-2  mt-2">
                                        <label for="reseller_contact" class="form-label">Reseller Contact:</label>
                                        <input type="text" class="form-control" id="reseller_contact" placeholder="" value=""
                                            required>
                                    </div>
    
                                    <div class="col-md-4 d-flex align-items-center gap-2  mt-2">
                                        <label for="activity_date" class="form-label">Activity Date:</label>
                                        <input type="text" class="form-control" id="activity_date" placeholder=""
                                            value="" required>
                                    </div>
    
                                    <div class="col-md-4 d-flex align-items-center gap-2  mt-2">
                                        <label for="end_user" class="form-label">End User:</label>
                                        <input type="text" class="form-control" id="end_user" placeholder=""
                                            value="" required>
                                    </div>
    
                                    <div class="col-md-4 d-flex align-items-center gap-2  mt-2">
                                        <label for="EU_Contact" class="form-label">End User Contact</label>
                                        <input type="text" class="form-control" id="EU_Contact" placeholder=""
                                            value="" required>
                                    </div>
    
                                    <div class="col-md-4 d-flex align-items-center gap-2  mt-2">
                                        <label for="engineer" class="form-label">Engineers:</label>
                                        <input type="text" class="form-control" id="engineer" placeholder=""
                                            value="" required>
                                    </div>
    
                                    <div class="col-md-8 d-flex align-items-center gap-2  mt-2">
                                        <label for="activity_details"> Activity Details:</label>
                                        <textarea class="form-control" id="activity_details" rows="3"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
    
                        <div class="card mt-2" id="act_done">
                            <div class="card-header">
                                Activity Done
                            </div>
    
                            <div class="card-body">
                                <div class="row">
                                    <div class="form-group">
                                        <textarea class="form-control" id="Act_Done"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
    
                        
                <div class="card mt-2" id="MultiParticipant">
                    <div class="card-header">
                        Approvers
                    </div>
    
                    <div class="card-body">
                        <div class="row">
    
                            <div class="col-md-4 d-flex align-items-center gap-2  mt-2">
                                <label for="company_name" class="form-label">Company Name:</label>
                                <input type="text" class="form-control" id="company_name" placeholder=""
                                    value="" required>
                            </div>
    
                            <div class="col-md-4 d-flex align-items-center gap-2  mt-2">
                                <label for="approver_name" class="form-label">Approver Name:</label>
                                <input type="text" class="form-control" id="approver_name" placeholder=""
                                    value="" required>
                            </div>
    
                            <div class="col-md-4 d-flex align-items-center gap-2  mt-2">
                                <label for="position" class="form-label">Position:</label>
                                <input type="text" class="form-control" id="position" placeholder=""
                                    value="" required>
                            </div>
    
                            <div class="col-md-4 d-flex align-items-center gap-2  mt-2">
                                <label for="email_add" class="form-label">Email:</label>
                                <input type="text" class="form-control" id="email_add" placeholder=""
                                    value="" required>
                            </div>
    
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
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4="
        crossorigin="anonymous"></script>

    <!-- Include DataTables JavaScript -->
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>

    <!-- Include DataTables Bootstrap 5 Integration -->
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

    {{-- Include Select2 script cdn --}}
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <!-- Include your script.js file -->
    <script src="{{ asset('assets/tab-activity/act-com-accept-script.js') }}"></script>

    <!-- DataTables Buttons Extension -->
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.colVis.min.js"></script>
@endsection
