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

    <form id="searchMethod" method="get" enctype="multipart/form-data" action="#"
        style="margin-top: 20px; ">

        <div class="row d-flex flex-row justify-content-center align-items-center">

            <p class="title">ACTIVITY COMPLETION ACCEPTANCE</p>

            <div class="col-2 d-flex p-2 align-items-center">
                <label class="pe-2"><b>From</b></label>
                <input type="date" class="form-control" name="StartDate" id="datepicker" />
            </div>

            <div class="col-2 d-flex p-2 align-items-center">
                <label class="pe-2"><b>To</b></label>
                <input type="date" class="form-control" name="EndDate" id="datepicker" />
            </div>

            <div class="col-2 d-flex p-2 align-items-center">
                <select class="form-control" id="engineername" name="engineers[]" 
                   required></select>
            </div>

            <div class="col-1 p-2">
                <input type="submit" value="Filter" name="search" class="btn btn-primary" />
            </div>

        </div>
    </form>


    <div class="row d-flex flex-row justify-content-center align-items-center mt-2 ps-3 pe-3">
        <div class="table-responsive">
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
                    </tr>
                </thead>
                <tbody>

                    @if (isset($getTotalManday))
                        @foreach ($getTotalManday as $totalManday)
                            <tr>
                                <td>{{ $totalManday->ar_project }}</td>
                                <td>{{ optional($totalManday->projectname)->proj_name }}</td>
                                <td>{{ optional($totalManday->MandaytimeFrom)->key_time }}</td>
                                <td>{{ optional($totalManday->MandaytimeTo)->key_time }}</td>
                                <td>{{ optional($totalManday->MandayEngr)->engr_name }}</td>
                                <td>{{ htmlspecialchars($totalManday->durationInDays) }}</td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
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
@endsection