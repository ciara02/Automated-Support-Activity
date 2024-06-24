@extends('layouts.base')
@section('content')
@include('Modal.activity-report-modal')
    <!-- Include DataTables CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">

    <!-- Include DataTables Bootstrap 5 CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">

    <!-- Include your custom CSS -->
    <link href="{{ asset('assets/tab-layout/stylebase.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/tab-report/report.css') }}" rel="stylesheet">
    <div class=" p-5">
        <div class="row d-flex flex-row justify-content-center align-items-center mt-3">

            <div class="col-2 d-flex p-2 align-items-center">
                <label class="pe-2"><b>From</b></label>
                <input type="date" class="form-control" name="StartDate" id="startDate" required />
            </div>
    
            <div class="col-2 d-flex p-2 align-items-center">
                <label class="pe-2"><b>To</b></label>
                <input type="date" class="form-control" name="EndDate" id="endDate" required />
            </div>
    
            <div class="col-2 d-flex p-2 align-items-center">
                <select class="form-control projcategory" id="projectcategorydropdown" data-bs-toggle="dropdown"
                    aria-haspopup="true" aria-expanded="false" required>
                    <option value="">--Select Project Category--</option>
                    <option value="DigiKnow">DigiKnow</option>\
                    <option value="DigiKnow Per Engineer">DigiKnow Per Engineer</option>
                    <option value="DigiKnow Per Product Line">DigiKnow Per Product Line</option>
                    <option value="Maintain Projects">Maintain Projects</option>
                    <option value="Ongoing Projects">Ongoing Projects</option>
                    <option value="Project Progress Report">Project Progress Report</option>
                    <option value="Solution Center">Solution Center</option>
                    <option value="Solution Center per Product Line">Solution Center per Product Line</option>
                    <option value="sTraCert">sTraCert</option>
                    <option value="Compiled Reports">Compiled Reports</option>
                </select>
            </div>
    
            <div class="col-1 p-2" id="filterContainer">
                <button id="filterButton" class="btn btn-primary">Filter</button>
    
                <div id="loading" style="display: none;">
                    <div class="spinner-border text-dark" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
                
            </div>
        </div>
    
        <div class="mt-3 ps-3 pe-3">
    
    
            <div class="row mt-4  cancel justify-content-start d-flex gap-2 mb-3">
                <a class="btn btn-success" href="#" style="width: fit-content" role="button">CSV</a>
                <a class="btn btn-success" href="#" style="width: fit-content" role="button">Excel</a>
                <a class="btn btn-success" href="#" style="width: fit-content" role="button">Print</a>
                <a class="btn btn-primary" href="#" id="newproj_opportunity" style="width: fit-content"
                    role="button">New Project/Opportunity</a>
            </div>
    
    
            <div class="table-responsive">
                <table id="project-table" class="cell-border table table-striped" style="width:100%">
    
                    <thead>
                        <tr>
                            <th>Project Code</th>
                            <th>Project Name</th>
                            <th>Date Filed</th>
                            <th>Business Unit</th>
                            <th>Product Line</th>
                            <th>Service Category</th>
                            <th>OR</th>
                            <th>INV</th>
                            <th>MBS</th>
                            <th>PO</th>
                            <th>SO</th>
                            <th>FT</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Project Amount</th>
                            <th>Status</th>
                            <th>Reseller</th>
                            <th>End User</th>
                            <th>Project Manday</th>
                            <th>Financial Status</th>
                            <th>Doer & Engineers</th>
                            <th>Project Sign Off</th>
                            <th>Special Instruction</th>
                        </tr>
                    </thead>
    
                    <tbody>
                        @if (isset($projects))
                            @foreach ($projects as $project)
                                <tr>
                                    <td>{{ $project->proj_code }}</td>
                                    <td>{{ $project->proj_name }}</td>
                                    <td>{{ $project->created_date }}</td>
                                    <td>{{ optional($project->businessUnit)->business_unit }}</td>
                                    
                                    <td>{{ $project->product_line }}</td>
                                    <td>{{ $project->service_category }}</td>
                                    <td>{{ $project->original_receipt }}</td>
                                    <td>{{ $project->inv }}</td>
                                    <td>{{ $project->mbs }}</td>
                                    <td>{{ $project->po_number }}</td>
                                    <td>{{ $project->so_number }}</td>
                                    <td>{{ $project->ft_number }}</td>
                                    <td>{{ $project->proj_startDate }}</td>
                                    <td>{{ $project->proj_endDate }}</td>
    
                                    <td>{{ number_format($project->proj_amount, 2) }}</td>
                                    <td>{{ $project->status }}</td>
                                    <td>{{ $project->reseller }}</td>
                                    <td>{{ $project->endUser }}</td>
                                    <td>{{ $project->manday }}</td>
                                    <td>{{ optional($project->financial_status)->payment_status }}</td>
                                    <td>
                                        @if ($project->doer_engineers && $project->doer_engineers->isNotEmpty())
                                            {!! implode('<br><br>', $project->doer_engineers->pluck('eng_name')->toArray()) !!}
                                        @else
                                            No Doers/Engineers
                                        @endif
                                    </td>
                                    <td>{{ $project->signoff }}</td>
                                    <td>{!! nl2br($project->special_instruction) !!}</td>
                                </tr>
                            @endforeach
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
   



    <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4="
        crossorigin="anonymous"></script>

    <!-- Include DataTables JavaScript -->
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>

    <!-- Include DataTables Bootstrap 5 Integration -->
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

    <!-- Include your script.js file -->

    <script src="{{ asset('assets/tab-report/reportscript.js') }}"></script>

    <script src="{{ asset('assets/tab-report/compiledreport.js') }}"></script>
@endsection
