@extends('layouts.base')
@section('content')
    @include('tab-isupport-service.implementation.implementation-modal')
    <!-- Include Bootstrap CSS -->
    <link rel="stylesheet" type="text/css"
        href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/css/bootstrap.min.css">

    <!-- Include DataTables CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">

    <!-- Include DataTables Bootstrap 5 CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <!-- Include DataTables Buttons CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/1.7.1/css/buttons.dataTables.min.css">

    <!-- Include your custom CSS -->
    <link href="{{ asset('assets/tab-layout/stylebase.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/Modal/modal.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/tab-isupport-service/implementation-maintenance.css') }}" rel="stylesheet">


            <div class="">
                    <div id="loadingOverlay" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background-color:rgba(0,0,0,0.5); z-index:9999;">
                        <div style="position:absolute; top:50%; left:50%; transform:translate(-50%, -50%); text-align:center;">
                            <div class="spinner-border2" style="width: 3rem; height: 3rem;" role="status">
                                <span class="sr-only"></span>
                            </div>
                        </div>
                    </div>

                    <p class="title-text"><i class="bi bi-inboxes-fill" style="color: #dc3545"></i> Cash Advance Request History</p>

                    <p>Filter by Type & Status:</p>
                    <div class="d-flex align-items-center" style="gap: 1rem; margin-bottom: 1rem;">
                        <div class="d-flex align-items-center">
                            <label class="pe-2 mb-0" style="white-space: nowrap;"><b>Select Status</b></label>
                            <select class="form-control form-select" name="Status" id="status">
                                <option value="All">All</option>
                                <option value="For Approval">For Approval</option>
                                <option value="Approved">Approved</option>
                                <option value="Disapproved">Disapproved</option>
                                <option value="Cancelled">Cancelled</option>
                                <option value="Rejected">Rejected</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="datatable_custom_style">
                        <div class="datatable_custom_borderbox">
                            <div class="table-btn-container d-flex justify-content-start gap-2">
                </div>
                    <table id="cash-request-table" class="basic-border nowrap" style="width: 100%;">
                          <colgroup>
                            <col style="width: 10%;">
                            <col style="width: 50%;">
                            <col style="width: 10%;">
                            <col style="width: 10%;">
                            <col style="width: 10%;">
                            <col style="width: 10%;">
                        </colgroup>
                        <thead>
                            <tr>
                                <th>Project Type</th>
                                <th>Project Name</th>
                                <th>Date Filed</th>
                                <th>Requested By</th>
                                <th>Status</th>
                                <th>Project Reference ID</th>
                            </tr>
                        </thead>
                        <tbody>
                         @if (isset($cashRequests))
                            @foreach ($cashRequests as $request)
                                <tr>
                                    <td class="proj_type">{{ $request->project_type }}</td>
                                    <td class="proj_name truncate">{{ $request->proj_name }}</td>
                                    <td class="date_filed">{{ $request->date_filed }}</td>
                                    <td class="requested_by">{{ $request->requested_by}}</td>
                                    <td class="status">{{ $request->status }}</td>
                                    <td class="proj_ref">
                                        <a href="{{ $request->hash_link }}" class="proj_ref_link">
                                            {{ $request->proj_ref_id }}
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                         @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
@include('Modal.cash-history-modal')
@if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    <!-- Include jQuery before other scripts -->
    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>

    <!-- Include DataTables JavaScript -->
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>

    <!-- Include DataTables Bootstrap 5 Integration -->
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

    <!-- Include your script.js file -->
    <script src="{{ asset('assets/tab-isupport-service/cash-request-logs.js') }}"></script>


    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <!-- Include DataTables Buttons Extension JavaScript -->
    <script src="https://cdn.datatables.net/buttons/1.7.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.7.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.7.1/js/buttons.print.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/5.0.0-alpha1/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


@endsection