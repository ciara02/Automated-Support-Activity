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
    <link href="{{ asset('assets/tab-certifications/certification.css') }}" rel="stylesheet">

    <div class="pscontainer p-5">

        <p class="title">CERTIFICATIONS</p>
        <div class="row d-flex flex-row justify-content-center align-items-center">
            <form id="" method="get" enctype="multipart/form-data" action="">
                <div class="row d-flex flex-row justify-content-center align-items-center">
                    <div class="col-2 d-flex p-1 align-items-center ">
                        <select class="form-select form-select mb-2 text-center" id="meritdemeritDropdown"
                            aria-haspopup="true" aria-expanded="false" style="width: 250px;" name="meritdemeritDropdown">
                            <option value="" selected>PER INCENTIVE STATUS</option>
                            <option value="">PER ENGINEER</option>
                            <option value="">PER PRODUCT LINE</option>
                        </select>
                    </div>

                    <div class="col-2 p-1 mb-2">
                        <a href="" type="button" id="removeButton" value="Remove" name="searchSystem"
                            class="btn btn-outline-secondary btn-md icon-input"><i class="bi bi-arrow-clockwise"></i></a>
                        <button type="submit" class="btn btn-outline-secondary  btn-md icon-input">
                            <i class="bi bi-funnel-fill"></i> FILTER
                        </button>
                    </div>
                </div>
            </form>
        </div>
        <div class="certification-table-btn">
        </div>

        <div class="table-responsive">
            <table id="certificationTable" class="cell-border table table-striped "style="max-width: 100px;">
                <thead>
                    <tr>
                        <th style="width:10%">Release Status</th>
                        <th style="width:10%">Incentive Status</th>
                        <th style="width:10%">Date</th>
                        <th style="width:10%">Engineer</th>
                        <th style="width:10%">Type</th>
                        <th style="width:10%">Exam Type</th>
                        <th>Incentive Details</th>
                        <th>Amount</th>
                        <th style="width:10%">Product Line</th>
                        <th>Title</th>
                        <th>Exam Code</th>
                        <th>Score</th>
                        <th>Takes</th>



                    </tr>
                </thead>
                <tbody>

                    @if (isset($incentives))
                        @foreach ($incentives as $incentive)
                            <tr class="clickable-row" data-href="">
                                <td></td>
                                <td>{{ $incentive->incStatus_name }}</td>
                                <td>{{ $incentive->ar_activityDate }}</td>
                                <td>{{ $incentive->engr_name }}</td>
                                <td>{{ $incentive->type_name }}</td>
                                <td>{{ $incentive->exam_name }}</td>
                                <td>{{ $incentive->incDetails_name }}</td>
                                <td>
                                    {{ empty($incentive->ar_incAmount) ? 0 : $incentive->ar_incAmount }}

                                </td>
                                <td style="height: 50px; white-space: pre-wrap;"> {{ $incentive->ProductLine }}</td>
                                <td style="width: 10%; max-width: 100px; white-space: normal;">{{ $incentive->ar_title }}
                                </td>
                                <td style="width: 10%;">{{ $incentive->ar_examName }}</td>
                                <td>{{ $incentive->ar_score }}</td>
                                <td>
                                    {{ $incentive->ar_takeStatus }}
                                    {{ $incentive->ar_takeStatus == 1 ? 'take' : 'takes' }}

                                </td>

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
    <script src="{{ asset('assets/tab-certifications/cert-script.js') }}"></script>

    <!-- DataTables Buttons Extension -->
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.colVis.min.js"></script>
@endsection
