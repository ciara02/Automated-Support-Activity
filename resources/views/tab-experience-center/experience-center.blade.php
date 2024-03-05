@extends('layouts.base')
@section('content')
    <!-- Include DataTables CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">

    <!-- Include DataTables Bootstrap 5 CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">

    <!-- Include your custom CSS -->
    <link href="{{ asset('assets/tab-layout/stylebase.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/tab-exp-center/exp-center.css') }}" rel="stylesheet">
    <div class="exp-container p-5">
        <p class="title ">EXPERIENCE CENTER </p>

        <div class="exp-center-table-btn">
            <div class="table-responsive">
                <table id="expCenterTable" class="cell-border table table-striped "style="max-width: 100px;">
                    <thead>
                        <tr>
                            <th style="width:10%">Program</th>
                            <th style="width:10%">Date</th>
                            <th style="width:10%">Reference #</th>
                            <th style="width:10%">Engineer</th>
                            <th style="width:10%">Product Line</th>
                            <th style="width:10%">Reseller</th>
                            <th style="width:10%">Activity Details</th>
                            <th style="width:10%">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if (isset($experience))
                            @foreach ($experience as $exp)
                                <tr class="clickable-row" data-toggle="modal"
                                    data-target="#experienceModal{{ $exp->id }}">
                                    <td>{{ optional($exp->program_ExpCenter)->program_name }}</td>
                                    <td>{{ $exp->ar_activityDate }}</td>
                                    <td>{{ $exp->ar_refNo }}</td>
                                    <td style="width:10%; height: 50px; white-space: normal;">
                                        {{ optional($exp->engr_ExpCenter)->engr_name }}</td>
                                    <td style="width:10%; height: 50px; white-space: normal;">
                                        {{ optional($exp->productLine_ExpCenter)->ProductLine }}</td>
                                    <td>{{ $exp->ar_resellers }}</td>
                                    <td style="width:10%; height: 50px; white-space: normal;">{{ $exp->ar_activity }}</td>
                                    <td>{{ optional($exp->status_ExpCenter)->status_name }}</td>

                                </tr>
                            @endforeach
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
        <!-- Modal -->
        <div class="modal fade" id="experienceModal" tabindex="-1" role="dialog" aria-labelledby="experienceModal"
            aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        ...
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary">Save changes</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>

    <!-- Include jQuery before other scripts -->

    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

    <!-- Include DataTables JavaScript -->
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>

    <!-- DataTables Buttons Extension -->
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.colVis.min.js"></script>

    <!-- Include your script.js file -->
    <script src="{{ asset('assets/tab-exp-center/exp-centerScript.js') }}"></script>
@endsection
