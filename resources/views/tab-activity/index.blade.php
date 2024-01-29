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

    <p class="title">Activity Reports</p>


    <form id="searchMethod" method="get" enctype="multipart/form-data" action="{{ route('tab-activity.search') }}">
        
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

 <!-- Button trigger modal -->
<button type="button" class="btn btn-primary mb-2" id="quick_add_activitybtn" data-bs-toggle="modal" data-bs-target="#add_quick_activity">
    Quick Add Activity
  </button>
  
  <!-- Modal -->
  <div class="modal fade" id="add_quick_activity" tabindex="-1" aria-labelledby="add_quick_activity" aria-hidden="true">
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
                            <input type="date" class="form-control" id="validationServer10"
                                value="" required>
                        </div>


                        <div class="col-md-4  align-items-center gap-2 mb-2">
                            <label for="validationServer10" class="form-label">References #:</label>
                            <input type="text" class="form-control" id="ref_no"
                                value="" required readonly>
                        </div>

                        <div class="col-md-4  align-items-center gap-2 mb-2">
                            <label for="validationServer10" class="form-label">Engineer:</label>
                            <input type="text" class="form-control" id="validationServer10"
                                value="" required readonly>
                        </div>

                        <div class="col-md-4  align-items-center gap-2 mb-2">
                            <label for="validationServer10" class="form-label">From:</label>
                            <input type="date" class="form-control" id="validationServer10"
                                value="" required>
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

    @if(request()->has('engineername'))
        @php
            $engineername = request('engineername');
        @endphp
        <a class="btn btn-success" href="{{ route('tab-activity.print', ['engineername' => $engineername]) }}"role="button"  target="_blank">Print</a>
    @else
        <!-- Display a message or handle it in a way that makes sense for your application -->
        <a class="btn btn-success disabled" href="#" role="button">Print</a>
    @endif

    <a class="btn btn-success" href="{{ route('tab-activity.create') }}" role="button">New Activity</a>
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
    <script src="{{ asset('assets/tab-activity/script.js') }}"></script>

    <!-- DataTables Buttons Extension -->
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.colVis.min.js"></script>
@endsection
