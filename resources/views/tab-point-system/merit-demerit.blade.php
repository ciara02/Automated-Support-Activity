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

            <a class="btn btn-success" href="#" style="width: fit-content" role="button">CSV</a>
            <a class="btn btn-success" href="#" style="width: fit-content" role="button">Excel</a>
            <a class="btn btn-success" href="#" style="width: fit-content" role="button">Print</a>

            <a class="btn btn-success" href="{{ route('tab-point-system.createMeritDemerit') }}" style="width: fit-content"
                role="button">New
                Merit/Demerit
                Form</a>


        </div>


        {{-- <table id="datatable1" class="table table-striped" style="width:100%"> --}}
        <table id="datatable3" class="table table-striped" style="width:100%; overflow-x: auto;">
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


                @if (isset($user_list))
                    @foreach ($user_list as $user)
                        <tr>
                            {{-- <td>{{ $user->act_report->ar_activityDate}}</td>
                    <td>{{ $user->act_report->ar_refNo }}</td>
                    <td>{{ $user->engr_name }}</td>
                    <td>{{ $user->timeFrom->key_time ?? '' }}</td>
                    <td>{{ $user->timeTo->key_time ?? '' }}</td>
                    <td>{{ $user->category->report_name ?? '' }}</td>
                    <td>{{ $user->activitytype->type_name ?? '' }}</td>
                    <td>{{ $user->product_line ?? '' }}</td> 
                    <td>{{ $user->act_report->ar_activity }}</td>
                    <td>{{ $user->act_report->ar_resellers }}</td>
                    <td>{{ $user->act_report->ar_venue }}</td>
                    <td>{{ $user->statustype->status_name }}</td> --}}

                            {{-- ----------------------------------------------------- --}}

                            {{-- <td>{{ $user->ar_activityDate}}</td>
                    <td>{{ $user->engr->engr_ar_id }}</td>
                    <td>{{ $user->engr->engr_name }}</td>
                    <td>{{ $user->timeFrom->key_time ?? '' }}</td>
                    <td>{{ $user->timeTo->key_time ?? '' }}</td>
                    <td>{{ $user->category->report_name ?? '' }}</td>
                    <td>{{ $user->activitytype->type_name ?? '' }}</td>
                    <td>{{ $user->product_line ?? '' }}</td> 
                    <td>{{ $user->ar_activity }}</td>
                    <td>{{ $user->ar_resellers }}</td>
                    <td>{{ $user->ar_venue }}</td>
                    <td>{{ $user->statustype->status_name }}</td> --}}


                            {{-- <td>{{ $user->engr->ar_activityDate }}</td>
                            <td>{{ $user->engr->ar_refNo }}</td>
                            <td>{{ $user->engr_name }}</td>
                            <td>{{ $user->engr->timeFrom->key_time ?? '' }}</td>
                            <td>{{ $user->engr->timeTo->key_time ?? '' }}</td>
                            <td>{{ $user->engr->category->report_name ?? '' }}</td>
                            <td>{{ $user->engr->activitytype->type_name ?? '' }}</td>

                            <td>{{ $user->engr->prod_line->ProductLine ?? '' }}</td>

                            <td>{{ $user->engr->ar_activity }}</td>
                            <td>{{ $user->engr->ar_resellers }}</td>
                            <td>{{ $user->engr->ar_venue }}</td>
                            <td>{{ $user->engr->statustype->status_name }}</td> --}}

                        </tr>
                    @endforeach
                @endif

                {{-- ==================================================================== --}}


            </tbody>
        </table>
    </div>

    <!-- Include jQuery before other scripts -->
    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>

    <!-- Include DataTables JavaScript -->
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>

    <!-- Include DataTables Bootstrap 5 Integration -->
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

    <!-- Include your script.js file -->
    <script src="{{ asset('assets/tab-point-system/point_system_script.js') }}"></script>
@endsection
