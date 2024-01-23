@extends('layouts.base')
@section('content')
    <!-- Include DataTables CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">

    <!-- Include DataTables Bootstrap 5 CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
  
    <!-- Include your custom CSS -->
    <link href="{{ asset('assets/stylebase.css') }}" rel="stylesheet">

    <div class="row d-flex flex-row justify-content-center align-items-center mt-2">

        <div class="col-2 d-flex p-2 align-items-center">
            <label class="pe-2"><b>From</b></label>
            <input type="date" class="form-control" name="StartDate" id="datepicker" />
        </div>

        <div class="col-2 d-flex p-2 align-items-center">
            <label class="pe-2"><b>To</b></label>
            <input type="date" class="form-control" name="EndDate" id="datepicker" />
        </div>
        
        <div class="col-2 d-flex p-2 align-items-center">
            <select class="form-control projcategory" id="projectcategorydropdown" data-bs-toggle="dropdown"
                aria-haspopup="true" aria-expanded="false">
                <option value="" selected disabled>--Select Project Category--</option>
                <option value="DigiKnow Per Engineer">DigiKnow Per Engineer</option>
                <option value="DigiKnow Per Product Line">DigiKnow Per Product Line</option>
                <option value="Maintain Projects">Maintain Projects</option>
                <option value="Ongoing Projects">Ongoing Projects</option>
                <option value="Project Progress Report">Project Progress Report</option>
                <option value="Solution Center">Solution Center</option>
                <option value="Solution Center per Product Line">Solution Center per Product Line</option>
                <option value="sTraCert">sTraCert</option>
            </select>
        </div>

        <div class="col-1 p-2">
            <input type="submit" value="Filter" name="search" class="btn btn-primary" />
        </div>
    </div>

<div class="mt-3 ps-3 pe-3">

    <div class="row mt-4  cancel justify-content-start d-flex gap-2 mb-3">
        <a class="btn btn-success" href="#" style="width: fit-content" role="button">CSV</a>
        <a class="btn btn-success" href="#" style="width: fit-content" role="button">Excel</a>
        <a class="btn btn-success" href="#" style="width: fit-content" role="button">Print</a>
        <a class="btn btn-primary disabled" href="#" id="newproj_opportunity" style="width: fit-content" role="button">New Project/Opportunity Button</a>
    </div>

    <table id="datatable2" class="table table-striped" style="width:100%" >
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

            <td>1</td>
            <td>John Doe</td>
            <td>john@example.com</td>
            <td>30</td>
            <td>New York</td>
            <td>USA</td>
            <td>123-456-7890</td>
            <td>Software Engineer</td>
            <td>$80,000</td>
            <td>2022-01-01</td>
            <td>Active</td>
            <td><button class="btn btn-info">Edit</button></td>
            </tr>
            <tr>
                <td>2</td>
                <td>Jane Smith</td>
                <td>jane@example.com</td>
                <td>25</td>
                <td>Los Angeles</td>
                <td>USA</td>
                <td>987-654-3210</td>
                <td>Graphic Designer</td>
                <td>$60,000</td>
                <td>2022-02-15</td>
                <td>Inactive</td>
                <td><button class="btn btn-info">Edit</button></td>
            </tr>


        </tbody>
    </table>
</div>

    {{-- <!-- Include your script.js file -->
        <script src="{{ asset('assets/datatable.js') }}"></script>

         <!-- Include DataTables JavaScript -->
         <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
        <!-- Include DataTables Bootstrap 5 Integration -->
        <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script> --}}

    <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4="
        crossorigin="anonymous"></script>

    <!-- Include DataTables JavaScript -->
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <!-- Include DataTables Bootstrap 5 Integration -->
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

    <!-- Include your script.js file -->

    <script src="{{ asset('assets/reportscript.js') }}"></script>

@endsection
