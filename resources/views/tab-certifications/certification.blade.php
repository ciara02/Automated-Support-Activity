@extends('layouts.base')
@section('content')
    <!-- Include Bootstrap CSS -->
    <link rel="stylesheet" type="text/css"
        href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/css/bootstrap.min.css">

    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

    <!-- Include DataTables CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">

    <!-- Include DataTables Bootstrap 5 CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <!-- Include your custom CSS -->
    <link href="{{ asset('assets/tab-layout/stylebase.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/tab-certifications/certification.css') }}" rel="stylesheet">

    <div class="cert-container p-5">

        <p class="title ">CERTIFICATIONS</p>
        <div class="row d-flex flex-row justify-content-center align-items-center">
            <div class="row d-flex flex-row justify-content-center align-items-center">
                <div class="col-2 d-flex align-items-center ">
                    <select class="form-select form-select mb-2 text-center" id="perCertDropdown" aria-haspopup="true"
                        aria-expanded="false" style="width: 250px;" name="perCertDropdown">
                        <option value="inc_Status" selected>PER INCENTIVE STATUS</option>
                        <option value="per_Engr">PER ENGINEER</option>
                        <option value="per_Product">PER PRODUCT LINE</option>
                    </select>
                </div>

            </div>
        </div>
        <div class="certification-table-btn">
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
                            <th>attachment</th>




                        </tr>
                    </thead>
                    <tbody>

                        @if (isset($incentives))
                            @foreach ($incentives as $incentive)
                                <tr class="clickable-row" data-toggle="modal"
                                    data-refNo="{{ $incentive->ar_refNo . '|' . $incentive->ProductCode . '|' . $incentive->program_name . '|' . $incentive->report_name . '|' . $incentive->status_name . '|' . $incentive->att_name }}  "
                                    data-ar-take-status="{{ $incentive->ar_takeStatus }}"
                                    data-target="#certificationModal{{ $incentive->id }}">
                                    <td class="release-status"></td>
                                    <td class="incentive-status">{{ $incentive->incStatus_name }}</td>
                                    <td class="date">{{ $incentive->ar_activityDate }}</td>
                                    <td class="engr">{{ $incentive->engr_name }}</td>
                                    <td class="type">{{ $incentive->type_name }}</td>
                                    <td class="exam_type">{{ $incentive->exam_name }}</td>
                                    <td class="incentive-details">{{ $incentive->incDetails_name }}</td>
                                    <td class="amt">
                                        {{ empty($incentive->ar_incAmount) ? 0 : $incentive->ar_incAmount }}

                                    </td>
                                    <td class="prod_Line" style="height: 50px; white-space: pre-wrap;">
                                        {{ $incentive->ProductLine }}</td>
                                    <td class="inc_title" style="width: 10%; max-width: 100px; white-space: normal;">
                                        {{ $incentive->ar_title }}
                                    </td>
                                    <td class="exam_code" style="width: 10%;">{{ $incentive->ar_examName }}</td>
                                    <td class="score">{{ $incentive->ar_score }}</td>
                                    <td class="takes" id="takeStatus">
                                        {{ $incentive->ar_takeStatus }}
                                        {{ $incentive->ar_takeStatus == 1 ? 'take' : 'takes' }}

                                    </td>
                                    <td>{{ $incentive->att_name }}</td>
                                </tr>
                            @endforeach
                        @endif


                    </tbody>
                </table>
            </div>
        </div>

        <!-- Modal -->
        <form id="editform">
            <div class="modal fade" id="certificationModal" tabindex="-1" role="dialog"
                aria-labelledby="certificationModalLabel" aria-hidden="true">
                <div class="modal-dialog  modal-xl" role="document">
                    <div class="modal-content">

                        <button type="button" id="closeButtn" class="close custom-close-btn" data-dismiss="modal"
                            aria-label="closeButtn">
                            <span aria-hidden="true">&times;</span>
                        </button>

                        <div class="modal-header "style="margin-bottom:20px;">
                            <div><img src="{{ asset('assets/img/official-logo.png') }}" class="vst-logo ">

                                <p class="refNo" id="refNo">Reference No:</p>

                            </div>
                            <div class="card card-custom">
                                <div class = "row gap-2 p-3">
                                    <div class="col-md-6 d-flex align-items-center gap-2">
                                        <label for="reportDropdown" class="me-2">Report:</label>
                                        <select class="form-select" id="reportDropdown" data-bs-toggle="dropdown" disabled
                                            aria-haspopup="true" aria-expanded="false" required name="type">
                                            <option value="suppReq">Support Request</option>
                                            <option value="suppSer">iSupport Services</option>
                                            <option value="client">Client Calls</option>
                                            <option value="internal">Internal Enablement</option>
                                            <option value="partner">Partner Enablement/Recruitment</option>
                                            <option value="suppAct">Supporting Activity</option>
                                            <option value="skillDev">Skills Development</option>
                                            <option value="others">Others</option>
                                        </select>

                                    </div>



                                    <div class="col-md-5 d-flex align-items-center gap-2">
                                        <label for="projectTypesDropdown" class="col-md-6">Project Types:</label>
                                        <select class="form-select " id="rprojectTypesDropdown" data-bs-toggle="dropdown"
                                            disabled aria-haspopup="true" aria-expanded="false" required name="type">
                                            <option value="" selected></option>
                                            <option value="implementation">Implementation</option>
                                            <option value="maintenance">Maintenance Agreement</option>
                                        </select>

                                    </div>

                                    <div class="w-100"></div>

                                    <div class="col-md-6 d-flex align-items-center gap-2">
                                        <label for="statusDropdown" class="me-2">Status:</label>
                                        <select class="form-select" id="statusDropdown" data-bs-toggle="dropdown"
                                            disabled aria-haspopup="true" aria-expanded="false" required
                                            name="statusDropdown">
                                            <option value="pending">Pending</option>
                                            <option value="cancelled">Cancelled</option>
                                            <option value="activity_created">Activity Report being created</option>
                                            <option value="completed">Completed</option>
                                        </select>

                                    </div>
                                    <div class="col-md-5 d-flex align-items-center gap-2">
                                        <label for="projectDropdown" class="me-2">Project:</label>
                                        <select class="form-select" id="projectDropdown" data-bs-toggle="dropdown"
                                            disabled aria-haspopup="true" aria-expanded="false" required
                                            name="projectDropdown">
                                            <option value="" selected></option>

                                        </select>

                                    </div>


                                </div>
                            </div>

                        </div>

                        <div class="modal-body">
                            <div class="card  ">
                                <div class="card-header">
                                    View/Edit Certification
                                </div>
                                <div class="card-body">
                                    <div class="">

                                        <div class="col  align-items-center gap-2 mb-2">
                                            <div class="input-group mb-2">
                                                <div class="input-group-prepend">
                                                    <div class="input-group-text">Activity</div>
                                                </div>
                                                <input type="text" class="form-control" id="activityTitle" disabled>
                                            </div>
                                        </div>

                                        <div class="col-md-4  align-items-center gap-2 mb-2" style="margin-top: 15px;">
                                            <div class="input-group mb-2">
                                                <div class="input-group-prepend">
                                                    <div class="input-group-text">Activity Date:</div>
                                                </div>
                                                <input type="date" class="form-control" id="date" value=""
                                                    disabled>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">

                                        <div class="col  align-items-center gap-2 mb-2" style="margin-top: 15px;">
                                            <div class="input-group
                                        mb-2">
                                                <div class="input-group-prepend">
                                                    <div class="input-group-text">Product Line:</div>
                                                </div>
                                                <input type="text" class="form-control" id="productLine" multiple
                                                    disabled>
                                            </div>
                                        </div>

                                        <div class="col align-items-center mb-2" style="margin-top: 15px;">
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <div class="input-group-text">Engineer:</div>
                                                </div>
                                                <select class="custom-select-lg" id="engineers" name="engineers"
                                                    disabled></select>
                                            </div>
                                        </div>



                                        <div class="w-100"></div>

                                        <div class="col  align-items-center gap-2 mb-2">
                                            <div class="input-group mb-2">
                                                <div class="input-group-prepend">
                                                    <div class="input-group-text">Product Code:</div>
                                                </div>
                                                <textarea id="productCodes" class="form-control" rows="3" disabled></textarea>

                                            </div>
                                        </div>
                                        <div class="col align-items-center gap-2 mb-2">
                                            <div class="input-group mb-2">
                                                <div class="input-group-prepend">
                                                    <div class="input-group-text">Send Copy To:</div>
                                                </div>
                                                <input type="text" class="form-control" id="inlineFormInputGroup"
                                                    disabled>
                                            </div>
                                        </div>

                                        <div class="row">

                                            <div class=" d-flex align-items-center gap-3">
                                                <label for="activityTypeDropdown" class="me-2">Activity
                                                    Type:</label>
                                                <select class="form-select " id="activityTypeDropdown" disabled
                                                    data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"
                                                    style="width: 300px;" required name="type">
                                                    <option value="techCert">Technical Certification</option>
                                                    <option value="sales">Sales Certification</option>
                                                    <option value="technology">Technology or Product Skills Devt</option>
                                                    <option value="vendor">Vendor Training</option>
                                                    <option value="bootcamp">Bootcamp Attended</option>
                                                    <option value="tct">TCT (Technology Cross Training) - Attended
                                                    </option>
                                                    <option value="tps">TPS Led Softskills Training</option>
                                                    <option value="hr">HR-Led Training</option>
                                                </select>

                                            </div>

                                            <div class=" p-3 d-flex align-items-center gap-5">
                                                <label for="programDropdown" class="me-2">Program:</label>
                                                <select class="form-select  " id="programDropdown" disabled
                                                    data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"
                                                    style="width: 300px;" required name="programDropdown">
                                                    <option value="experience">VSTECS Experience Center</option>
                                                    <option value="none">None</option>
                                                </select>

                                            </div>


                                            <div class="col  align-items-center gap-2 mb-2" style="margin-top: 15px;">
                                                <div class="input-group mb-2">
                                                    <div class="input-group-prepend">
                                                        <div class="input-group-text">Title:</div>
                                                    </div>
                                                    <input type="text" class="form-control" id="title" disabled>
                                                </div>
                                            </div>
                                            <div class="w-100"></div>
                                            <div class="col align-items-center gap-2 mb-2 " style="margin-top: 15px;">
                                                <div class="input-group mb-2">
                                                    <div class="input-group-prepend">
                                                        <div class="input-group-text">Exam Code/Name:</div>
                                                    </div>
                                                    <input type="text" class="form-control" id="examCode" disabled>
                                                </div>
                                            </div>

                                            <div class="w-100"></div>
                                            <div class="col-md-4 d-flex align-items-center gap-4">
                                                <label for="takeStatusDropdown" class="col-md-4">Take Status:</label>
                                                <select class="form-select" id="takeStatusDropdown" disabled
                                                    data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"
                                                    style="width: 300px;" required name="takeStatusDropdown"
                                                    data-ar-take-status="{{ $incentive->ar_takeStatus }}">
                                                    <option value="take1">Take 1 </option>
                                                    <option value="take2">Take 2 </option>
                                                    <option value="ntTake">Nth Take</option>
                                                </select>
                                            </div>

                                            <div class="col-md-3 d-flex align-items-center gap-2">
                                                <label for="scoreDropdown" class="me-2">Score:</label>
                                                <select class="form-select " id="scoreDropdown" data-bs-toggle="dropdown"
                                                    disabled aria-haspopup="true" aria-expanded="false"
                                                    style="width: 300px;" required name="type">
                                                    <option value="passed">Passed</option>
                                                    <option value="failed">Failed</option>
                                                </select>

                                            </div>
                                            <div class="col-md-5 d-flex align-items-center gap-3">
                                                <label for="examTypeDropdown" class="col-md-3">Exam Type:</label>
                                                <select class="form-select " id="examTypeDropdown"
                                                    data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"
                                                    style="width: 300px;" required name="examTypeDropdown" disabled>
                                                    <option value="promTech">Prometric Technical Exam</option>
                                                    <option value="promSales">Prometric Sales Exam</option>
                                                    <option value="olTech">Online Technical Exam</option>
                                                    <option value="olSales">Online Sales Exam</option>
                                                </select>

                                            </div>
                                            <div class="col-md-5 d-flex align-items-center" style="margin-top: 15px;">
                                                <label for="incentiveStatusDropdown" class="col-md-5">Incentive
                                                    Status:</label>
                                                <select class="form-select " id="incentiveStatusDropdown"
                                                    data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"
                                                    style="width: 300px;" required name="incentiveStatusDropdown"
                                                    disabled>
                                                    <option value="request">For HR Request</option>
                                                    <option value="collected">Collected</option>
                                                    <option value="noIncentive">No Incentive</option>
                                                </select>

                                            </div>

                                            <div class="col-md-7 d-flex align-items-center " style="margin-top: 15px;">
                                                <label for="incentiveDetailsDropdown" class="col-md-3  ">Incentive
                                                    Details:</label>
                                                <select class="form-select" id="incentiveDetailsDropdown" disabled
                                                    data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"
                                                    required name="incentiveDetailsDropdown">
                                                    <option value="complex1">Preferred - Complex (1 exam track) => P5000
                                                    </option>
                                                    <option value="complex2">Preferred - Complex (2 or more exams track) =>
                                                        P10000
                                                    </option>
                                                    <option value="simple1">Preferred - Simple (1 exam track) => P3000
                                                    </option>
                                                    <option value="simple2">Preferred - Simple (2 or more exams track) =>
                                                        P5000
                                                    </option>
                                                    <option value="suppComp1">Supplemental - Complex (1 exam track) =>
                                                        P2000
                                                    </option>
                                                    <option value="suppComp2">Supplemental - Complex (2 or more exams
                                                        track) => P3000
                                                    </option>
                                                    <option value="suppSimp1">Supplemental - Simple (1 exam track) =>
                                                        P500
                                                    </option>
                                                    <option value="suppSimp2">Supplemental - Simple (2 or more exams
                                                        track)
                                                        =>
                                                        P1000
                                                    </option>
                                                </select>

                                            </div>

                                            <div class="col-md-5  align-items-center gap-2 mb-2"
                                                style="margin-top: 15px;">
                                                <div class="input-group mb-2">
                                                    <div class="input-group-prepend">
                                                        <div class="input-group-text">Incentive Amount:</div>
                                                    </div>
                                                    <input type="text" class="form-control" id="amount" disabled>
                                                </div>
                                            </div>


                                        </div>

                                    </div>
                                    <div class="col d-flex align-items-center gap-3 " style="margin-top:10px">
                                        <label class="form-label" for="fetchFile"
                                            id="fetchFile"><b>Attachments:<b></label>
                                    </div>

                                    <div class="col-md-5 d-flex align-items-center gap-6" style="margin-top: 10px;">
                                        <label class="form-label col-md-5" for="customFile"><b>Add Attachments:<b></label>
                                        <input type="file" class="form-control" id="customFile" disabled>
                                    </div>
                                </div>


                            </div>

                            <div class="d-flex justify-content-center gap-2 " style="margin-top:10px">
                                <button type="button" class="btn btn-danger" id="editCert">Edit</button>
                                <button type="button" class="btn btn-primary">Forward</button>
                                <button type="button" class="btn btn-success">Clone</button>

                            </div>
                            <div class="modal-footer" style="margin-top:20px">
                                <p class="text-center">© 2018 Copyright MSI-ECS Phils. All rights
                                    reserved.
                                </p>
                            </div>
                        </div>

                    </div>
                </div>
        </form>
    </div>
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

    <!-- Bootstrap JavaScript -->
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <!-- Include DataTables ColReorder extension -->
    <script src="https://cdn.datatables.net/colreorder/1.7.0/js/dataTables.colReorder.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

@endsection
