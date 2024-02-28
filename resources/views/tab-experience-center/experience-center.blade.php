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
                            @foreach ($experience as $experience)
                                <tr>
                                    <td>{{ $experience->program_name }}</td>
                                    <td>{{ $experience->ar_activityDate }}</td>
                                    <td>{{ $experience->ar_refNo }}</td>
                                    <td style="width:10%; height: 50px; white-space: normal;">{{ $experience->engr_name }}
                                    </td>
                                    <td style="width:10%; height: 50px; white-space: normal;">{{ $experience->ProductLine }}
                                    </td>
                                    <td>{{ $experience->ar_resellers }}</td>
                                    <td style="width:10%; height: 50px; white-space: normal;">{{ $experience->ar_activity }}
                                    </td>
                                    <td>{{ $experience->status_name }}</td>

                                </tr>
                            @endforeach
                        @endif
                    </tbody>
                </table>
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
