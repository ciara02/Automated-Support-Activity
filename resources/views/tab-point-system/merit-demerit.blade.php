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
    <div class="allbody">

        <p class="title">Merit / Demerit View - All</p>


        <form id="">
            <div class="row d-flex flex-row justify-content-center align-items-center">
                <div class="col-2 d-flex p-2 align-items-center">

                    <select class="form-select form-select mb-3" id="pointSystemDropdown" data-bs-toggle="dropdown"
                        aria-haspopup="true" aria-expanded="false" style="width: 200px;">
                        <option value="" selected disabled>TYPE </option>
                        <option value="Merit">MERIT</option>
                        <option value="Demerit">DEMERIT</option>
                    </select>
                </div>

                <div class="col-2 d-flex p-2 align-items-center">

                    <select class="form-select form-select mb-3" id="pointSystemDropdown" data-bs-toggle="dropdown"
                        aria-haspopup="true" aria-expanded="false" style="width: 200px;">
                        <option value="" selected disabled>STATUS</option>
                        <option value="Merit">For Approval</option>
                        <option value="Demerit">Approval</option>
                    </select>
                </div>

                <div class="col-1 p-2">
                    <input type="submit" value="Filter" name="search" class="btn btn-primary" />
                </div>

            </div>
        </form>


        <div class="row mt-4  cancel justify-content-start d-flex gap-2 mb-3">

            <a class="btn btn-secondary" href="#" style="width: fit-content" role="button"> <i
                    class="bi bi-download"></i> CSV</a>
            <a class="btn btn-secondary" href="#" style="width: fit-content" role="button"> <i
                    class="bi bi-download"></i> Excel</a>
            <a class="btn btn-secondary" href="#" style="width: fit-content" role="button"> <i
                    class="bi bi-download"></i> Print</a>

            <a class="btn btn-secondary" href="{{ route('tab-point-system.createMeritDemerit') }}"
                style="width: fit-content" role="button"><i class="bi bi-plus"></i>New
                Merit/Demerit
                Form</a>


        </div>


        <div class="table-responsive">
            <table id="datatable3" class="table table-striped" style="width:100%; overflow-x: auto;">
                <thead>
                    <tr>

                        <th>Engineer</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Type</th>
                        <th>Points</th>
                        <th>Details</th>
                        <th>Author</th>
                        <th>Counter Explanation</th>

                    </tr>
                </thead>
                <tbody>


                    @if (isset($records))
                        @foreach ($records as $record)
                            <tr class="clickable-row"
                                data-href="{{ route('tab-point-system.editMeritDemerit', ['id' => $record->id]) }}">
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
    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>

    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

    <!-- Include DataTables JavaScript -->
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>

    <!-- Include DataTables Bootstrap 5 Integration -->
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

    <!-- Include your script.js file -->
    <script src="{{ asset('assets/tab-point-system/point_system_script.js') }}"></script>
@endsection
