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
    <link href="{{ asset('assets/stylebase.css') }}" rel="stylesheet">

<div class="allbody">

    <p class="title">Activity Reports</p>


    <form id="searchMethod" method="get" enctype="multipart/form-data" action="{{ route('getreports') }}">
        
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
                <input type="text" class="form-control" name="engineername" placeholder="Enter Engineer's Name" id="engineername" />
            </div>

            <div class="col-1 p-2">
                <input type="submit" value="Filter" name="search" class="btn btn-primary" />
            </div>

        </div>
    </form>


 <a class="btn btn-primary mb-3" href="#" id="btn_quickActivity" role="button">Add Quick Activity</a>

      <div class="container-fluid text-center">
        <table class="table table-bordered">
            <tbody>
                <tr>
                    <td>
                        <label for="validationServer10" class="form-label">Date:</label>
                        <input type="date" class="form-control" id="validationServer10" value="" required>
                    </td>
                    <td>
                        <label for="validationServer10" class="form-label">References#:</label>
                        <input type="text" class="form-control" id="validationServer10" value="" required>
                    </td>
                    <td>
                        <label for="validationServer10" class="form-label">Engineer:</label>
                         <input type="text" class="form-control" id="validationServer10" value="" required>
                    </td>
                    <td>
                        <label for="validationServer10" class="form-label">From:</label>
                         <input type="date" class="form-control" id="validationServer10" value="" required>
                    </td>
                    <td>
                        <label for="validationServer10" class="form-label">To:</label>
                         <input type="date" class="form-control" id="validationServer10" value="" required>
                    </td>
                    <td>
                        <label for="validationServer10" class="form-label">Category:</label>
                         <input type="text" class="form-control" id="validationServer10" value="" required>
                    </td>
                    <td>
                        <label for="validationServer10" class="form-label">Act. Type:</label>
                         <input type="text" class="form-control" id="validationServer10" value="" required>
                    </td>
                    <td>
                        <label for="validationServer10" class="form-label">Product Line:</label>
                        <input type="text" class="form-control" id="validationServer10" value="" required>
                    </td>
                    <td>
                        <label for="validationServer10" class="form-label">Act. Details:</label>
                         <input type="text" class="form-control" id="validationServer10" value="" required>
                    </td>
                    <td>
                        <label for="validationServer10" class="form-label">Reseller:</label>
                        <input type="text" class="form-control" id="validationServer10" value="" required>
                    </td>
                    <td>
                        <label for="validation   Server10" class="form-label">Venue:</label>
                         <input type="text" class="form-control" id="validationServer10" value="" required>
                    </td>
                    <td>
                        <label for="validationServer10" class="form-label">Status:</label>
                         <input type="text" class="form-control" id="validationServer10" value="" required>
                    </td>
                    <td class="align-bottom">
                        <a class="btn btn-primary" href="#" role="button">Save</a>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
    

<div class="row mt-4  cancel justify-content-start d-flex gap-2 mb-3">

    <a class="btn btn-success" href="#" style="width: fit-content" role="button">CSV</a>
    <a class="btn btn-success" href="#" style="width: fit-content" role="button">Excel</a>
    <a class="btn btn-success" href="#" style="width: fit-content" role="button">Print</a>

    <a class="btn btn-success" href="/Newproject" style="width: fit-content" role="button">New Activity</a>
</div>

  
    {{-- <table id="datatable1" class="table table-striped" style="width:100%"> --}}
        <table id="datatable1" class="table table-striped" style="width:100%; overflow-x: auto;">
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

   
        @if(isset($user_list))
            @foreach ($user_list as $user)
                <tr>
                    <td>{{ $user->engr->ar_activityDate}}</td>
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
                     <td>{{ $user->engr->statustype->status_name }}</td> 
 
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
    <script src="{{ asset('assets/script.js') }}"></script>
@endsection
