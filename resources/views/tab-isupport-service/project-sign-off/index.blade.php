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
        <p class="title">Project Sign-off</p>

        <form id="searchMethod" method="get" enctype="multipart/form-data" action="#">
            <div class="row d-flex flex-row justify-content-center align-items-center">
                <div class="col-2 d-flex p-2 align-items-center">
                    <label class="pe-2"><b>From</b></label>
                    <input type="date" class="form-control" name="StartDate" id="datepicker" />
                </div>
    
                <div class="col-2 d-flex p-2 align-items-center">
                    <label class="pe-2"><b>To</b></label>
                    <input type="date" class="form-control" name="EndDate" id="datepicker" />
                </div>
    
                <div class="col-2 p-2">
                    <input type="text" class="form-control" name="engineername" placeholder="Enter Engineer's Name" id="engineername" value="{{ request('engineername') }}"/>
                </div>
    
                <div class="col-1 p-2">
                    <input type="submit" value="Filter" name="search" class="btn btn-primary" />
                </div>
            </div>
        </form>

        <div class="table-btn-container">
            <a class="btn btn-success" href="#" role="button" target="_blank">Print</a>
        </div>

        <table id="implementation-datatable" class="table table-striped">
            <thead>
                <tr>
                    <th>Date Created</th>
                    <th>Project Name</th>
                    <th>Business Unit</th>
                    <th>Product Line</th>
                    <th>Service Category</th>
                    <th>OR</th>
                    <th>INV</th>
                    <th>MBS</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <th>Reseller</th>
                    <th>End User</th>
                    <th>Project Manager</th>
                    <th>Project Member</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                {{-- table rows loops here --}}
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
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
    <script src="{{ asset('assets/tab-isupport-service/script.js') }}"></script>

    <!-- DataTables Buttons Extension -->
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.colVis.min.js"></script>
@endsection
