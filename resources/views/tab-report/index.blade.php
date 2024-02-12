@extends('layouts.base')
@section('content')
    <!-- Include DataTables CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">

    <!-- Include DataTables Bootstrap 5 CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">

    <!-- Include your custom CSS -->
    <link href="{{ asset('assets/tab-layout/stylebase.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/tab-report/report.css') }}" rel="stylesheet">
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

        <!-- Button trigger modal -->
        <button type="button" class="btn btn-primary" id="quick_add_activitybtn" data-bs-toggle="modal"
            data-bs-target="#add_quick_activity">
            Quick Add Project/Opportunity
        </button>

        <!-- Add Quick Activity Modal -->
        <div class="modal fade" id="add_quick_activity" tabindex="-1" aria-labelledby="add_quick_activity"
            aria-hidden="true">
            <div class="modal-dialog  modal-xl">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="add_quick_activity"> Project/Opportunity Form</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">


                        <div class="card" id="quick_addActivity">
                            <div class="card-header">
                                Quick Add Project/Opportunity
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4 align-items-center gap-2 mb-2">
                                        <label for="validationServer10" class="form-label">Project Code</label>
                                        <input type="text" class="form-control" id="validationServer10" value=""
                                            required>
                                    </div>


                                    <div class="col-md-4  align-items-center gap-2 mb-2">
                                        <label for="validationServer10" class="form-label">Project Name:</label>
                                        <input type="text" class="form-control" id="ref_no" value="" required
                                            readonly>
                                    </div>

                                    <div class="col-md-4  align-items-center gap-2 mb-2">
                                        <label for="validationServer10" class="form-label">Date Filed:</label>
                                        <input type="date" class="form-control" id="validationServer10" value=""
                                            required>
                                    </div>

                                    <div class="col-md-4  align-items-center gap-2 mb-2">
                                        <label for="validationServer10" class="form-label">Business Unit:</label>
                                        <input type="text" class="form-control" id="validationServer10" value=""
                                            required>
                                    </div>

                                    <div class="col-md-4  align-items-center gap-2 mb-2">
                                        <label for="validationServer10" class="form-label">Product Line:</label>
                                        <input type="text" class="form-control" id="validationServer10"
                                            value="" required>
                                    </div>

                                    <div class="col-md-4  align-items-center gap-2 mb-2">
                                        <label for="validationServer10" class="form-label">Service Category:</label>
                                        <input type="text" class="form-control" id="validationServer10"
                                            value="" required>
                                    </div>

                                    <div class="col-md-4  align-items-center gap-2 mb-2">
                                        <label for="validationServer10" class="form-label">OR:</label>
                                        <input type="text" class="form-control" id="validationServer10"
                                            value="" required>
                                    </div>

                                    <div class="col-md-4  align-items-center gap-2 mb-2">
                                        <label for="validationServer10" class="form-label">INV:</label>
                                        <input type="text" class="form-control" id="validationServer10"
                                            value="" required>
                                    </div>

                                    <div class="col-md-4  align-items-center gap-2 mb-2">
                                        <label for="validationServer10" class="form-label">MBS:</label>
                                        <input type="text" class="form-control" id="validationServer10"
                                            value="" required>
                                    </div>

                                    <div class="col-md-4  align-items-center gap-2 mb-2">
                                        <label for="validationServer10" class="form-label">PO:</label>
                                        <input type="text" class="form-control" id="validationServer10"
                                            value="" required>
                                    </div>

                                    <div class="col-md-4  align-items-center gap-2 mb-2">
                                        <label for="validationServer10" class="form-label">SO:</label>
                                        <input type="text" class="form-control" id="validationServer10"
                                            value="" required>
                                    </div>


                                    <div class="col-md-4  align-items-center gap-2 mb-2">
                                        <label for="validationServer10" class="form-label">FT:</label>
                                        <input type="text" class="form-control" id="validationServer10"
                                            value="" required>
                                    </div>


                                    <div class="col-md-4  align-items-center gap-2 mb-2">
                                        <label for="validationServer10" class="form-label">Start Date:</label>
                                        <input type="date" class="form-control" id="validationServer10"
                                            value="" required>
                                    </div>



                                    <div class="col-md-4  align-items-center gap-2 mb-2">
                                        <label for="validationServer10" class="form-label">End Date:</label>
                                        <input type="date" class="form-control" id="validationServer10"
                                            value="" required>
                                    </div>

                                    <div class="col-md-4  align-items-center gap-2 mb-2">
                                        <label for="validationServer10" class="form-label">Project Amount:</label>
                                        <input type="text" class="form-control" id="validationServer10"
                                            value="" required>
                                    </div>

                                    <div class="col-md-4  align-items-center gap-2 mb-2">
                                        <label for="validationServer10" class="form-label">Completed:</label>
                                        <input type="text" class="form-control" id="validationServer10"
                                            value="" required>
                                    </div>

                                    <div class="col-md-4  align-items-center gap-2 mb-2">
                                        <label for="validationServer10" class="form-label">Reseller:</label>
                                        <input type="text" class="form-control" id="validationServer10"
                                            value="" required>
                                    </div>

                                    <div class="col-md-4  align-items-center gap-2 mb-2">
                                        <label for="validationServer10" class="form-label">End User:</label>
                                        <input type="text" class="form-control" id="validationServer10"
                                            value="" required>
                                    </div>

                                    <div class="col-md-4  align-items-center gap-2 mb-2">
                                        <label for="validationServer10" class="form-label">Project Manday:</label>
                                        <input type="text" class="form-control" id="validationServer10"
                                            value="" required>
                                    </div>

                                    <div class="col-md-4  align-items-center gap-2 mb-2">
                                        <label for="validationServer10" class="form-label">Mandays:</label>
                                        <input type="text" class="form-control" id="validationServer10"
                                            value="" required>
                                    </div>

                                    <div class="col-md-4  align-items-center gap-2 mb-2">
                                        <label for="validationServer10" class="form-label">Doer & Engineers:</label>
                                        <input type="text" class="form-control" id="validationServer10"
                                            value="" required>
                                    </div>

                                    <div class="col-md-4  align-items-center gap-2 mb-2">
                                        <label for="validationServer10" class="form-label">Financial Status:</label>
                                        <input type="text" class="form-control" id="validationServer10"
                                            value="" required>
                                    </div>

                                    <div class="col-md-4  align-items-center gap-2 mb-2">
                                        <label for="validationServer10" class="form-label">Sign-off Status:</label>
                                        <input type="text" class="form-control" id="validationServer10"
                                            value="" required>
                                    </div>

                                    <div class="col-md-4  align-items-center gap-2 mb-2">
                                        <label for="validationServer10" class="form-label">Special Instruction:</label>
                                        <input type="text" class="form-control" id="validationServer10"
                                            value="" required>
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

        <!-- Click DataTable Row Modal -->
        <div class="modal fade" id="edit_datatable_row" tabindex="-1" aria-labelledby="edit_datatable_row"
            aria-hidden="true">
            <div class="modal-dialog  modal-xl">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="edit_datatable_row"> Project/Opportunity Form</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="card" id="quick_addActivity">
                            <div class="card-header">
                                Edit Project
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4 align-items-center gap-2 mb-2">
                                        <label for="project_code" class="form-label">Project Code</label>
                                        <input type="text" class="form-control" id="project_code" value=""
                                            required>
                                    </div>

                                    <div class="col-md-4  align-items-center gap-2 mb-2">
                                        <label for="project_name" class="form-label">Project Name:</label>
                                        <input type="text" class="form-control" id="project_name" value=""
                                            required readonly>
                                    </div>
                                    <div class="col-md-4  align-items-center gap-2 mb-2">
                                        <label for="validationServer10" class="form-label">Date Filed:</label>
                                        <input type="date" class="form-control" id="date_filed" value=""
                                            required>
                                    </div>

                                    <div class="col-md-4  align-items-center gap-2 mb-2">
                                        <label for="business_unit" class="form-label">Business Unit:</label>
                                        <input type="text" class="form-control" id="business_unit" value=""
                                            required>
                                    </div>

                                    <div class="col-md-4  align-items-center gap-2 mb-2">
                                        <label for="product_line" class="form-label">Product Line:</label>
                                        <input type="text" class="form-control" id="product_line" value=""
                                            required>
                                    </div>

                                    <div class="col-md-4  align-items-center gap-2 mb-2">
                                        <label for="serv_category" class="form-label">Service Category:</label>
                                        <input type="text" class="form-control" id="serv_category" value=""
                                            required>
                                    </div>

                                    <div class="col-md-4  align-items-center gap-2 mb-2">
                                        <label for="orig_receipt" class="form-label">OR:</label>
                                        <input type="text" class="form-control" id="orig_receipt" value=""
                                            required>
                                    </div>

                                    <div class="col-md-4  align-items-center gap-2 mb-2">
                                        <label for="inv" class="form-label">INV:</label>
                                        <input type="text" class="form-control" id="inv" value=""
                                            required>
                                    </div>

                                    <div class="col-md-4  align-items-center gap-2 mb-2">
                                        <label for="mbs" class="form-label">MBS:</label>
                                        <input type="text" class="form-control" id="mbs" value=""
                                            required>
                                    </div>

                                    <div class="col-md-4  align-items-center gap-2 mb-2">
                                        <label for="po" class="form-label">PO:</label>
                                        <input type="text" class="form-control" id="po" value=""
                                            required>
                                    </div>

                                    <div class="col-md-4  align-items-center gap-2 mb-2">
                                        <label for="so" class="form-label">SO:</label>
                                        <input type="text" class="form-control" id="so" value=""
                                            required>
                                    </div>


                                    <div class="col-md-4  align-items-center gap-2 mb-2">
                                        <label for="ft" class="form-label">FT:</label>
                                        <input type="text" class="form-control" id="ft" value=""
                                            required>
                                    </div>


                                    <div class="col-md-4  align-items-center gap-2 mb-2">
                                        <label for="start_date" class="form-label">Start Date:</label>
                                        <input type="date" class="form-control" id="start_date" value=""
                                            required>
                                    </div>



                                    <div class="col-md-4  align-items-center gap-2 mb-2">
                                        <label for="end_date" class="form-label">End Date:</label>
                                        <input type="date" class="form-control" id="end_date" value=""
                                            required>
                                    </div>

                                    <div class="col-md-4  align-items-center gap-2 mb-2">
                                        <label for="proj_amount" class="form-label">Project Amount:</label>
                                        <input type="text" class="form-control" id="proj_amount" value=""
                                            required>
                                    </div>

                                    <div class="col-md-4  align-items-center gap-2 mb-2">
                                        <label for="completed" class="form-label">Completed:</label>
                                        <input type="text" class="form-control" id="completed" value=""
                                            required>
                                    </div>

                                    <div class="col-md-4  align-items-center gap-2 mb-2">
                                        <label for="reseller" class="form-label">Reseller:</label>
                                        <input type="text" class="form-control" id="reseller" value=""
                                            required>
                                    </div>

                                    <div class="col-md-4  align-items-center gap-2 mb-2">
                                        <label for="end_user" class="form-label">End User:</label>
                                        <input type="text" class="form-control" id="end_user" value=""
                                            required>
                                    </div>

                                    <div class="col-md-4  align-items-center gap-2 mb-2">
                                        <label for="proj_manday" class="form-label">Project Manday:</label>
                                        <input type="text" class="form-control" id="proj_manday" value=""
                                            required>
                                    </div>

                                    <div class="col-md-4  align-items-center gap-2 mb-2">
                                        <label for="financial_status" class="form-label">Financial Status:</label>
                                        <input type="text" class="form-control" id="financial_status" value=""
                                            required>
                                    </div>

                                    <div class="col-md-4  align-items-center gap-2 mb-2">
                                        <label for="sign-off_status" class="form-label">Sign-off Status:</label>
                                        <input type="text" class="form-control" id="sign-off_status" value=""
                                            required>
                                    </div>

                                    <div class="col-md-12  align-items-center gap-2 mb-2">
                                        <label for="special_instruction" class="form-label">Special Instruction:</label>
                                        <textarea class="form-control" id="special_instruction" rows="3" required></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>



                        <div class="accordion  mt-2" id="show/hideMandays">
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#flush-collapseOne" aria-expanded="false"
                                        aria-controls="flush-collapseOne">
                                        Expand to show Engineers Manday
                                    </button>
                                </h2>
                                <div id="flush-collapseOne" class="accordion-collapse collapse"
                                    data-bs-parent="#show/hideMandays">
                                    <div class="accordion-body">
                                        <div class="modal-body">
                                                <div class="card-body">
                                                    <div class="row">
                                                        <div class="col-md-6 align-items-center gap-2 mb-2">
                                                            <label for="doer_engineer" class="form-label">Doer &
                                                                Engineer</label>
                                                            <input type="text" class="form-control" id="doer_engineer"
                                                                value="" required>
                                                        </div>
                                                        <div class="col-md-6 align-items-center gap-2 mb-2">
                                                            <label for="engr_manday" class="form-label">Engineer
                                                                Manday:</label>
                                                            <input type="text" class="form-control" id="engr_manday"
                                                                value="" required readonly>
                                                        </div>
                                                        <div class="col-md-4 offset-md-4 align-items-center gap-2 mb-2">
                                                            <label for="total_manday" class="form-label">Total
                                                                Manday:</label>
                                                            <input type="text" class="form-control" id="total_manday"
                                                                value="" required readonly>
                                                        </div>
                                                    </div>
                                                </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-primary">Edit</button>
                            <button type="button" class="btn btn-success">Save changes</button>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4  cancel justify-content-start d-flex gap-2 mb-3">
            <a class="btn btn-success" href="#" style="width: fit-content" role="button">CSV</a>
            <a class="btn btn-success" href="#" style="width: fit-content" role="button">Excel</a>
            <a class="btn btn-success" href="#" style="width: fit-content" role="button">Print</a>
            <a class="btn btn-primary disabled" href="#" id="newproj_opportunity" style="width: fit-content"
                role="button">New Project/Opportunity</a>
        </div>


        <div class="table-responsive">
            <table id="project-table" class="table table-striped" style="width:100%">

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
@endsection
