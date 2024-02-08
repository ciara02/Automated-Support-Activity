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
    <link href="{{ asset('assets/tab-point-system/point_system.css') }}" rel="stylesheet">
    <div class="pscontainer p-5">

        <p class="title">Merit / Demerit View - All</p>

        <form id="pointSystemSearch" method="get" enctype="multipart/form-data"
            action="{{ route('tab-point-system.searchSystem') }}">
            <div class="row d-flex flex-row justify-content-center align-items-center">
                <div class="col-2 d-flex p-1 align-items-center">
                    <select class="form-select form-select mb-2 text-center" id="meritdemeritDropdown" aria-haspopup="true"
                        aria-expanded="false" style="width: 200px;" name="meritdemeritDropdown">
                        <option value="" selected disabled>TYPE</option>
                        <option value="1" {{ session('selectedType') == '1' ? 'selected' : '' }}>MERIT</option>
                        <option value="0" {{ session('selectedType') == '0' ? 'selected' : '' }}>DEMERIT</option>
                    </select>
                </div>

                <div class="col-2 d-flex p-1 align-items-center">
                    <select class="form-select form-select mb-2 text-center" id="approvalDropdown" aria-haspopup="true"
                        aria-expanded="false" style="width: 200px;" name="approvalDropdown">
                        <option value="" selected disabled>STATUS</option>
                        <option value="For Approval" {{ session('selectedApproval') == 'For Approval' ? 'selected' : '' }}>
                            FOR APPROVAL</option>
                        <option value="Approved" {{ session('selectedApproval') == 'Approved' ? 'selected' : '' }}>APPROVED
                        </option>
                        <option value="Disapproved" {{ session('selectedApproval') == 'Disapproved' ? 'selected' : '' }}>
                            DISAPPROVED
                        </option>
                    </select>
                </div>

                <div class="col-2 p-1 mb-2">
                    <a href="{{ route('tab-point-system.index') }}" type="button" id="removeButton" value="Remove"
                        name="searchSystem" class="btn btn-outline-secondary btn-md icon-input"><i
                            class="bi bi-arrow-clockwise"></i></a>
                    <button type="submit" class="btn btn-outline-secondary  btn-md icon-input">
                        <i class="bi bi-funnel-fill"></i> FILTER
                    </button>
                </div>
            </div>
        </form>


        <div class="merit-demerit-table-btn">

            <a class="btn btn-secondary custom-button" href="{{ route('tab-point-system.print-merit-demerit') }}"
                role="button">
                <i class="bi bi-download"></i> Print</a>
            <a class="btn btn-secondary custom-button" href="{{ route('tab-point-system.create-merit-demerit') }}"
                role="button"><i class="bi bi-plus"></i>New
                Merit/Demerit Form</a>

        </div>

        <div class="table-responsive">
            <table id="meritdemeritTable" class="cell-border table table-striped " style="width:100%; overflow-x: auto;">
                <thead>
                    <tr>

                        <th style="width:10%">Engineer</th>
                        <th style="width:10%">Date</th>
                        <th style="width:10%">Status</th>
                        <th>Type</th>
                        <th>Points</th>
                        <th>Details</th>
                        <th style="width:10%">Author</th>
                        <th>Counter Explanation</th>



                    </tr>
                </thead>
                <tbody>


                    @if (isset($records))
                        @foreach ($records as $record)
                            <tr class="clickable-row"
                                data-href="{{ route('tab-point-system.edit', ['id' => $record->id]) }}">
                                <td>{{ $record->engineer }}</td>
                                <td>{{ $record->created_date }}</td>
                                <td>{{ $record->status }}</td>
                                <td>
                                    {{ $record->type == 1 ? 'Merit' : ($record->type == 0 ? 'Demerit' : 'Unknown Type') }}
                                </td>
                                <td>{{ $record->points }}</td>
                                <td>{{ $record->details }}</td>
                                <td>{{ $record->author }}</td>
                                <td>{{ $record->defense }}</td>

                            </tr>
                        @endforeach
                    @endif


                </tbody>
            </table>
        </div>
    </div>


    <!-- Include jQuery before other scripts -->

    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

    <!-- Include DataTables JavaScript -->
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>

    <!-- Include your script.js file -->
    <script src="{{ asset('assets/tab-point-system/point_system_script.js') }}"></script>

    <!-- DataTables Buttons Extension -->
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.colVis.min.js"></script>


@endsection
