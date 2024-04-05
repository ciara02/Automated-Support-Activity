@extends('layouts.base')
@section('content')
@include('Modal.activity-report-modal')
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

    <script src="{{ asset('assets/Modal/modal.js') }}"></script>

    <!-- DataTables Buttons Extension -->
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.colVis.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/5.0.0-alpha1/js/bootstrap.bundle.min.js"></script>

@endsection
