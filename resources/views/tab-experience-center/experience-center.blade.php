@extends('layouts.base')
@section('content')
    <!-- Include DataTables CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">

    <!-- Include DataTables Bootstrap 5 CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">

    <!-- Include your custom CSS -->
    <link href="{{ asset('assets/tab-layout/stylebase.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/tab-exp-center/exp-center.css') }}" rel="stylesheet">
    <div class="exp-container p-5">
        <p class="title ">EXPERIENCE CENTER </p>

        <div class="exp-center-table-btn">
            <div class="table-responsive">
                <table id="expCenterTable" class="cell-border table table-striped "style="max-width: 100px;">
                    <thead>
                        <tr>
                            <th style="width:10%">Program</th>
                            <th style="width:10%">Date</th>
                            <th style="width:10%">Reference #</th>
                            <th style="width:10%">Engineer</th>
                            <th style="width:10%">Product Line</th>
                            <th style="width:10%">Reseller</th>
                            <th style="width:10%">Activity Details</th>
                            <th style="width:10%">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if (isset($experience))
                            @foreach ($experience as $exp)
                                <tr class="clickable-row" data-toggle="modal" data-target="#experienceModal"
                                    data-refNo="{{ $exp->ar_resellers_contact . '|' . $exp->ar_endUser_contact . '|' . $exp->ar_endUser_loc . '|' . $exp->ar_resellers_phoneEmail . '|' . $exp->ar_endUser_phoneEmail . '|' . $exp->ar_endUser . '|' . optional($exp->activity_report_ExpCenter)->type_name . '|' . optional($exp->timeReported_ExpCenter)->key_time . '|' . optional($exp->timeExited_ExpCenter)->key_time . '|' . optional($exp->timeExpected_ExpCenter)->key_time . '|' . $exp->ar_venue . '|' . implode(', ', $exp->productCodes) . '|' . $exp->ar_custRequirements . '|' . $exp->ar_activityDone . '|' . $exp->ar_agreements . '|' . optional($exp->actionPlan_ExpCenter)->PlanTargetDate . '|' . $exp->ar_report . '|' . $exp->ar_status . '|' . optional($exp->actionPlan_ExpCenter)->PlanDetails . '|' . optional($exp->actionPlan_ExpCenter)->PlanOwner . '|' . $exp->ar_requester . '|' . $exp->ar_instruction . '|' . $exp->ar_sendCopyTo . '|' . $exp->ar_date_filed . '|' . $exp->ar_date_needed 
                                     . '|' . $exp->ar_takeStatus . '|' . $exp->ar_activityType . '|' . $exp->ar_POCproductModel . '|' . $exp->ar_POCassetOrCode . '|' . $exp->ar_POCdateStart . '|' . $exp->ar_POCdateEnd . '|' . $exp->ar_title . '|' . $exp->ar_examName . '|' . $exp->ar_score . '|' . $exp->ar_examType . '|' . $exp->ar_incStatus . '|' . $exp->ar_incDetails . '|' . $exp->ar_incAmount . '|' . $exp->ar_prodLearned . '|' . $exp->ar_trainingName . '|' . $exp->ar_location . '|' . $exp->ar_speakers . '|' . $exp->ar_attendeesBPs. '|' . $exp->ar_attendeesEUs. '|' . $exp->ar_attendeesMSI}} " >
                                    <td class="program_ExpCenter">
                                        {{ optional($exp->program_ExpCenter)->program_name }}</td>
                                    <td class="ar_activityDate">{{ $exp->ar_activityDate }}</td>
                                    <td class="ar_refNo">{{ $exp->ar_refNo }}</td>
                                    <td class="engr_ExpCenter" style="width:10%; height: 50px; white-space: normal;">
                                        {{ implode(', ', $exp->engineers) }}</td>
                                    <td class="productLine_ExpCenter" style="width:10%; height: 50px; white-space: normal;">
                                        {{ implode(', ', $exp->productLines) }}
                                    </td>
                                    <td class="ar_resellers">{{ $exp->ar_resellers }}</td>
                                    <td class="ar_activity" style="width:10%; height: 50px; white-space: normal;">
                                        {{ $exp->ar_activity }}</td>
                                    <td class="status_ExpCenter">{{ optional($exp->status_ExpCenter)->status_name }}</td>
                                </tr>
                            @endforeach
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
        <!-- Modal -->
        <div class="modal fade" id="experienceModal" tabindex="-1" role="dialog" aria-labelledby="experienceModal"
            aria-hidden="true">
            <div class="modal-dialog  modal-xl" role="document">
                <div class="modal-content">
                    <button type="button" id="closeButtn" class="close custom-close-btn" data-bs-dismiss="modal"
                        aria-label="closeButtn">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <div class="modal-header">
                        <div><img src="{{ asset('assets/img/official-logo.png') }}" class="vst-logo ">
                            <p class="refNo" id="refNo">Reference No:</p>
                        </div>
                        <div class="card card-custom">
                            <div class = "row gap-2 p-3">
                                <div class="col-md-6 d-flex align-items-center gap-2">
                                    <label for="reportDropdown" class="me-2">Report:</label>
                                    <select class="form-select" id="reportDropdown" data-bs-toggle="dropdown"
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
                                        aria-haspopup="true" aria-expanded="false" required name="type">
                                        <option value="" selected></option>
                                        <option value="implementation">Implementation</option>
                                        <option value="maintenance">Maintenance Agreement</option>
                                    </select>

                                </div>

                                <div class="w-100"></div>

                                <div class="col-md-6 d-flex align-items-center gap-2">
                                    <label for="statusDropdown" class="me-2">Status:</label>
                                    <select class="form-select" id="statusDropdown" data-bs-toggle="dropdown"
                                        aria-haspopup="true" aria-expanded="false" required name="statusDropdown">
                                        <option value="pending">Pending</option>
                                        <option value="cancelled">Cancelled</option>
                                        <option value="activity_created">Activity Report being created</option>
                                        <option value="completed">Completed</option>
                                    </select>

                                </div>
                                <div class="col-md-5 d-flex align-items-center gap-2">
                                    <label for="projectDropdown" class="me-2">Project:</label>
                                    <select class="form-select" id="projectDropdown" data-bs-toggle="dropdown"
                                        aria-haspopup="true" aria-expanded="false" required name="projectDropdown">
                                        <option value="" selected></option>

                                    </select>

                                </div>


                            </div>
                        </div>
                    </div>

                    <div class="modal-body">
                        <div class="card  ">
                            <div class="card-header custom-header-bg">
                                View/Edit Certification
                            </div>
                            <div class="card-body">
                                <div class="col  align-items-center gap-2 mb-2">
                                    <div id= "NotSRFirstPart">
                                        <div class="input-group mb-2">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text">Activity</div>
                                            </div>
                                            <input type="text" class="form-control" id="activityTitle">
                                        </div>
                                    </div>

                                </div>

                                {{-- contract Details --}}
                                <div class = "resellerField" id="resellerField">
                                    <div class="card custom-position">
                                        <div class="card-header custom-bg">
                                            Contract Details
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-4  align-items-center gap-2 mb-2"
                                                    style="margin-top: 15px; ">
                                                    <div class="input-group mb-2">
                                                        <div class="input-group-prepend">
                                                            <div class="input-group-text">Resellers: </div>
                                                        </div>
                                                        <input type="text" class="form-control" id="resellers">
                                                    </div>
                                                </div>

                                                <div class="col-md-4 align-items-center mb-2" style="margin-top: 15px;">
                                                    <div class="input-group mb-3">
                                                        <div class="input-group-prepend">
                                                            <div class="input-group-text">Resellers Contact:
                                                            </div>
                                                        </div>
                                                        <input type="text" class="form-control"
                                                            id="resellers_contact">
                                                    </div>
                                                </div>
                                                <div class="col-md-4 align-items-center mb-2" style="margin-top: 15px;">
                                                    <div class="input-group mb-3">
                                                        <div class="input-group-prepend">
                                                            <div class="input-group-text">Phone/Email: </div>
                                                        </div>
                                                        <input type="text" class="form-control"
                                                            id="reseller_phone_email">
                                                    </div>
                                                </div>
                                                <div class="col-md-4 align-items-center mb-2" style="margin-top: 15px;">
                                                    <div class="input-group mb-3">
                                                        <div class="input-group-prepend">
                                                            <div class="input-group-text small-text">(MSI if
                                                                internal
                                                                Enablement)<br>
                                                                EndUser:
                                                            </div>
                                                        </div>
                                                        <input type="text" class="form-control" id="endUserInternal">
                                                    </div>
                                                </div>
                                                <div class="col-md-4 align-items-center mb-2" style="margin-top: 15px;">
                                                    <div class="input-group mb-3">
                                                        <div class="input-group-prepend">
                                                            <div class="input-group-text"> EndUser Contact:
                                                            </div>
                                                        </div>
                                                        <input type="text" class="form-control" id="endUser_contact">
                                                    </div>
                                                    <div class="input-group mb-3">
                                                        <div class="input-group-prepend">
                                                            <div class="input-group-text"> EndUser Location:
                                                            </div>
                                                        </div>
                                                        <input type="text" class="form-control" id="endUser_Location">
                                                    </div>
                                                </div>
                                                <div class="col-md-4 align-items-center mb-2" style="margin-top: 15px;">
                                                    <div class="input-group mb-3">
                                                        <div class="input-group-prepend">
                                                            <div class="input-group-text">Phone/Email: </div>
                                                        </div>
                                                        <input type="text" class="form-control"
                                                            id="endUser_phone_email">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                {{-- SRFirstPart --}}
                                <div id="SRFirstPart" class="SRFirstPart">
                                    <div class="card custom-position">
                                        <div class="card-header custom-bg">
                                            Activity Details
                                        </div>

                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-4 align-items-center mb-2" style="margin-top: 15px;">
                                                    <div class="input-group mb-3">
                                                        <div class="input-group-prepend">
                                                            <div class="input-group-text">Requester:
                                                            </div>
                                                        </div>
                                                        <input type="text" class="form-control" id="Requester">
                                                    </div>
                                                </div>

                                                <div class="col-md-4 align-items-center mb-2" style="margin-top: 15px;">
                                                    <div class="input-group mb-3">
                                                        <div class="input-group-prepend">
                                                            <div class="input-group-text">Product Engineer Only: </div>
                                                        </div>
                                                        <input type="text" class="form-control" id="prodEngr">
                                                    </div>

                                                    <div class="input-group mb-2">
                                                        <div class="input-group-prepend">
                                                            <div class="input-group-text">Copy To:</div>
                                                        </div>
                                                        <input type="text" class="form-control" id="copyTo"
                                                            value="">
                                                    </div>
                                                </div>

                                                <div class="col-md-4  align-items-center mb-2" style="margin-top: 15px;">
                                                    <div class="input-group mb-3">
                                                        <div class="input-group-prepend">
                                                            <div class="input-group-text">Date Filed:</div>
                                                        </div>
                                                        <input type="date" class="form-control" id="dateFiled"
                                                            value="">
                                                    </div>
                                                    <div class="input-group mb-2">
                                                        <div class="input-group-prepend">
                                                            <div class="input-group-text">Date Needed:</div>
                                                        </div>
                                                        <input type="date" class="form-control" id="dateNeeded"
                                                            value="">
                                                    </div>

                                                </div>

                                                <div class="col-md-4  align-items-center gap-2 mb-2"
                                                    style="margin-top: 15px;">
                                                    <div class="input-group mb-2">
                                                        <div class="input-group-prepend">
                                                            <div class="input-group-text">Activity:</div>
                                                        </div>
                                                        <input type="text" class="form-control" id="activityName"
                                                            value="">
                                                    </div>
                                                </div>

                                                <div class="col-md-4  align-items-center gap-2 mb-2"
                                                    style="margin-top: 15px;">
                                                    <div class="input-group mb-2">
                                                        <div class="input-group-prepend">
                                                            <div class="input-group-text">Special Instruction:</div>
                                                        </div>
                                                        <input type="text" class="form-control"
                                                            id="specialInstruction" value="">
                                                    </div>
                                                </div>

                                                <div class="col-md-4  align-items-center gap-2 mb-2"
                                                    style="margin-top: 15px;">
                                                    <div class="input-group mb-2">
                                                        <div class="input-group-prepend">
                                                            <div class="input-group-text">Reference<br> Number:</div>
                                                        </div>
                                                        <input type="text" class="form-control" id="referenceNo"
                                                            value="">
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>

                                </div>
                                {{-- Activity Summary Report --}}
                                <div class = "secondPart" id="secondPart">

                                    <div>
                                        <div class="pendingNotSR" id="pendingNotSR">
                                            <div class="card custom-position">
                                                <div class="card-header custom-bg">
                                                    Activity Summary Report
                                                </div>
                                                <div class="card-body">
                                                    <div class="row">
                                                        <div class="col-md-4  align-items-center gap-2 mb-2"
                                                            style="margin-top: 15px;">
                                                            <div class="input-group mb-2">
                                                                <div class="input-group-prepend">
                                                                    <div class="input-group-text">Activity Date:</div>
                                                                </div>
                                                                <input type="date" class="form-control" id="date"
                                                                    value="">
                                                            </div>
                                                        </div>

                                                        <div class="col-md-4 align-items-center mb-2"
                                                            style="margin-top: 15px;">
                                                            <div class="input-group mb-3">
                                                                <div class="input-group-prepend">
                                                                    <div class="input-group-text">Time Reported <br> to
                                                                        Client:
                                                                    </div>
                                                                </div>
                                                                <input type="text" class="form-control"
                                                                    id="timeReportedto_Client">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4 align-items-center mb-2"
                                                            style="margin-top: 15px;">
                                                            <div class="input-group mb-3">
                                                                <div class="input-group-prepend">
                                                                    <div class="input-group-text">Time Exited <br> to
                                                                        Client:
                                                                    </div>
                                                                </div>
                                                                <input type="text" class="form-control"
                                                                    id="timeExitedto_Client">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4 align-items-center gap-2 mb-2"
                                                            style="margin-top: 15px;">
                                                            <div class="input-group mb-3">
                                                                <div class="input-group-prepend">
                                                                    <div class="input-group-text">Product Line:</div>
                                                                </div>
                                                                <input type="text" class="form-control"
                                                                    id="productLine" multiple>
                                                            </div>
                                                            <div class="input-group mb-3">
                                                                <div class="input-group-prepend">
                                                                    <div class="input-group-text">Product Code:</div>
                                                                </div>
                                                                <input type="text" class="form-control"
                                                                    id="productCode" multiple>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4 align-items-center mb-2"
                                                            style="margin-top: 15px;">
                                                            <div class="input-group mb-3">
                                                                <div class="input-group-prepend">
                                                                    <div class="input-group-text">Time Expected <br> by
                                                                        Client:
                                                                    </div>
                                                                </div>
                                                                <input type="text" class="form-control"
                                                                    id="timeExpectedby_Client">
                                                            </div>

                                                            <div class="input-group mb-3">
                                                                <div class="input-group-prepend">
                                                                    <div class="input-group-text">Venue: </div>
                                                                </div>
                                                                <input type="text" class="form-control"
                                                                    id="venue">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4 align-items-center mb-2"
                                                            style="margin-top: 15px;">
                                                            <div class="input-group mb-3">
                                                                <div class="input-group-prepend">
                                                                    <div class="input-group-text">Engineer: </div>
                                                                </div>
                                                                <input type="text" class="form-control"
                                                                    id="engr">
                                                            </div>
                                                        </div>
                                                        <div class="col align-items-center mb-2"
                                                            style="margin-top: 15px;">
                                                            <div class="input-group mb-3" id = "activitytypeModalshow">
                                                                <div class="input-group-prepend">
                                                                    <div class="input-group-text">Activity Type: </div>
                                                                </div>
                                                                <input type="text" class="form-control"
                                                                    id="activity_Type">
                                                            </div>

                                                            <div class="col input-group mb-3">
                                                                <div class="input-group-prepend">
                                                                    <div class="input-group-text">Program: </div>
                                                                </div>
                                                                <input type="text" class="form-control"
                                                                    id="program_Name">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class ="card" id="clientCallTypePOC">
                                                        <div class="card-body">
                                                            <div class="row">
                                                                <div class="col align-items-center mb-2"
                                                                    style="margin-top: 15px;">
                                                                    <div class="input-group mb-3">
                                                                        <div class="input-group-prepend">
                                                                            <div class="input-group-text">Product Model:
                                                                            </div>
                                                                        </div>
                                                                        <input type="text" class="form-control"
                                                                            id="prodModel">
                                                                    </div>

                                                                    <div class="input-group mb-3">
                                                                        <div class="input-group-prepend">
                                                                            <div class="input-group-text">Asset or Code:
                                                                            </div>
                                                                        </div>
                                                                        <input type="text" class="form-control"
                                                                            id="assetCode">
                                                                    </div>

                                                                </div>

                                                                <div class="col align-items-center mb-2"
                                                                    style="margin-top: 15px;">
                                                                    <div class="input-group mb-3">
                                                                        <div class="input-group-prepend">
                                                                            <div class="input-group-text">Date Start:</div>
                                                                        </div>
                                                                        <input type="date" class="form-control"
                                                                            id="dateStart" value="">
                                                                    </div>

                                                                    <div class="input-group mb-2">
                                                                        <div class="input-group-prepend">
                                                                            <div class="input-group-text">Date End:</div>
                                                                        </div>
                                                                        <input type="date" class="form-control"
                                                                            id="dateEndPOC" value="" pattern="\d{1,2}/\d{1,2}/\d{4}">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>


                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Pending SD --}}
                                    <div class="card custom-position" id="pendingSD">
                                        <div class="card-body ">
                                            <div class="row">
                                                <div class="col-md-4  align-items-center gap-2 mb-2"
                                                    style="margin-top: 15px;">
                                                    <div class="input-group mb-2">
                                                        <div class="input-group-prepend">
                                                            <div class="input-group-text">Activity Date:</div>
                                                        </div>
                                                        <input type="date" class="form-control" id="pendingdate"
                                                            value="">
                                                    </div>
                                                </div>

                                                <div class="col-md-4 align-items-center gap-2 mb-2"
                                                    style="margin-top: 15px;">
                                                    <div class="input-group mb-3">
                                                        <div class="input-group-prepend">
                                                            <div class="input-group-text">Product Line:</div>
                                                        </div>
                                                        <input type="text" class="form-control"
                                                            id="pendingproductLine" multiple>
                                                    </div>
                                                    <div class="input-group mb-3">
                                                        <div class="input-group-prepend">
                                                            <div class="input-group-text">Product Code:</div>
                                                        </div>
                                                        <input type="text" class="form-control"
                                                            id="pendingproductCode" multiple>
                                                    </div>
                                                </div>

                                                <div class="col-md-4 align-items-center mb-2" style="margin-top: 15px;">
                                                    <div class="input-group mb-3">
                                                        <div class="input-group-prepend">
                                                            <div class="input-group-text">Engineer: </div>
                                                        </div>
                                                        <input type="text" class="form-control" id="pendingengr">
                                                    </div>
                                                </div>
                                                <div class="col align-items-center mb-2" style="margin-top: 15px;">
                                                    <div class="input-group mb-3">
                                                        <div class="input-group-prepend">
                                                            <div class="input-group-text">Activity Type: </div>
                                                        </div>
                                                        <input type="text" class="form-control"
                                                            id="pendingactivity_Type">
                                                    </div>

                                                    <div class="col input-group mb-3">
                                                        <div class="input-group-prepend">
                                                            <div class="input-group-text">Program: </div>
                                                        </div>
                                                        <input type="text" class="form-control"
                                                            id="pendingprogram_Name">
                                                    </div>
                                                </div>

                                            </div>
                                            <div class="card" id="type1">
                                                <div class="row card-body">
                                                    <div class="col align-items-center mb-2" style="margin-top: 15px;">
                                                        <div class="input-group mb-3">
                                                            <div class="input-group-prepend">
                                                                <div class="input-group-text">Title: </div>
                                                            </div>
                                                            <input type="text" class="form-control" id="type1_Title">
                                                        </div>
                                                    </div>

                                                    <div class="col align-items-center mb-2" style="margin-top: 15px;">
                                                        <div class="input-group mb-3">
                                                            <div class="input-group-prepend">
                                                                <div class="input-group-text">Exam Name: </div>
                                                            </div>
                                                            <input type="text" class="form-control" id="type1_Exam">
                                                        </div>
                                                    </div>
                                                    <div class="w-100"></div>
                                                    <div
                                                        class="col-md-4 d-flex align-items-center gap-4 mb-3 custom-position">
                                                        <label for="takeStatusDropdown" class="col-md-4">Take
                                                            Status:</label>
                                                        <select class="form-select" id="takeStatusDropdown" disabled
                                                            data-bs-toggle="dropdown" aria-haspopup="true"
                                                            aria-expanded="false" style="width: 300px;" required
                                                            name="takeStatusDropdown">
                                                            <option value="take1">Take 1 </option>
                                                            <option value="take2">Take 2 </option>
                                                            <option value="ntTake">Nth Take</option>
                                                        </select>
                                                    </div>

                                                    <div
                                                        class="col-md-3 d-flex align-items-center gap-2 mb-3 custom-position">
                                                        <label for="scoreDropdown" class="me-2">Score:</label>
                                                        <select class="form-select " id="scoreDropdown"
                                                            data-bs-toggle="dropdown" disabled aria-haspopup="true"
                                                            aria-expanded="false" style="width: 300px;" required
                                                            name="type">
                                                            <option value="passed">Passed</option>
                                                            <option value="failed">Failed</option>
                                                        </select>

                                                    </div>
                                                    <div
                                                        class="col-md-5 d-flex align-items-center gap-3 mb-3 custom-position">
                                                        <label for="examTypeDropdown" class="col-md-3">Exam Type:</label>
                                                        <select class="form-select " id="examTypeDropdown"
                                                            data-bs-toggle="dropdown" aria-haspopup="true"
                                                            aria-expanded="false" style="width: 300px;" required
                                                            name="examTypeDropdown" disabled>
                                                            <option value="promTech">Prometric Technical Exam</option>
                                                            <option value="promSales">Prometric Sales Exam</option>
                                                            <option value="olTech">Online Technical Exam</option>
                                                            <option value="olSales">Online Sales Exam</option>
                                                        </select>

                                                    </div>
                                                    <div class="col-md-5 d-flex align-items-center mb-3 custom-position">
                                                        <label for="incentiveStatusDropdown" class="col-md-5">Incentive
                                                            Status:</label>
                                                        <select class="form-select " id="incentiveStatusDropdown"
                                                            data-bs-toggle="dropdown" aria-haspopup="true"
                                                            aria-expanded="false" style="width: 300px;" required
                                                            name="incentiveStatusDropdown" disabled>
                                                            <option value="request">For HR Request</option>
                                                            <option value="collected">Collected</option>
                                                            <option value="noIncentive">No Incentive</option>
                                                        </select>

                                                    </div>

                                                    <div class="col-md-7 d-flex align-items-center mb-3 custom-position">
                                                        <label for="incentiveDetailsDropdown" class="col-md-3  ">Incentive
                                                            Details:</label>
                                                        <select class="form-select" id="incentiveDetailsDropdown" disabled
                                                            data-bs-toggle="dropdown" aria-haspopup="true"
                                                            aria-expanded="false" required
                                                            name="incentiveDetailsDropdown">
                                                            <option value="complex1">Preferred - Complex (1 exam track) =>
                                                                P5000
                                                            </option>
                                                            <option value="complex2">Preferred - Complex (2 or more exams
                                                                track) =>
                                                                P10000
                                                            </option>
                                                            <option value="simple1">Preferred - Simple (1 exam track) =>
                                                                P3000
                                                            </option>
                                                            <option value="simple2">Preferred - Simple (2 or more exams
                                                                track) =>
                                                                P5000
                                                            </option>
                                                            <option value="suppComp1">Supplemental - Complex (1 exam track)
                                                                =>
                                                                P2000
                                                            </option>
                                                            <option value="suppComp2">Supplemental - Complex (2 or more
                                                                exams
                                                                track) => P3000
                                                            </option>
                                                            <option value="suppSimp1">Supplemental - Simple (1 exam track)
                                                                =>
                                                                P500
                                                            </option>
                                                            <option value="suppSimp2">Supplemental - Simple (2 or more
                                                                exams
                                                                track)
                                                                =>
                                                                P1000
                                                            </option>
                                                        </select>

                                                    </div>

                                                    <div class="col-md-5  align-items-center gap-2 mb-3 custom-position"
                                                        style="margin-top: 15px;">
                                                        <div class="input-group mb-2">
                                                            <div class="input-group-prepend">
                                                                <div class="input-group-text">Incentive Amount:</div>
                                                            </div>
                                                            <input type="text" class="form-control" id="amount"
                                                                disabled>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div id="type2">
                                                    <div class="card col-md-7 custom-position">
                                                        <div class="card-body ">
                                                            <div class="col align-items-center mb-2"
                                                                style="margin-top: 15px;">
                                                                <div class="input-group mb-3">
                                                                    <div class="input-group-prepend">
                                                                        <div class="input-group-text">Technology/ Product
                                                                            Learned: </div>
                                                                    </div>
                                                                    <input type="text" class="form-control"
                                                                        id="techProdLearned">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div id="type3">
                                                    <div class="card custom-position">
                                                        <div class="card-body row">
                                                            <div class="col-md-7 align-items-center mb-2"
                                                                style="margin-top: 15px;">
                                                                <div class="input-group mb-3">
                                                                    <div class="input-group-prepend">
                                                                        <div class="input-group-text">Training Name: </div>
                                                                    </div>
                                                                    <input type="text" class="form-control"
                                                                        id="trainingName">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-5 align-items-center mb-2"
                                                                style="margin-top: 15px;">
                                                                <div class="input-group mb-3">
                                                                    <div class="input-group-prepend">
                                                                        <div class="input-group-text"> Location: </div>
                                                                    </div>
                                                                    <input type="text" class="form-control"
                                                                        id="location">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-7 align-items-center mb-2"
                                                                style="margin-top: 15px;  font-weight: bold;">
                                                                <div class="input-group mb-3">
                                                                    <div class="input-group-prepend">
                                                                        <div class="input-group-text">Speaker/s: </div>
                                                                    </div>
                                                                    <input type="text" class="form-control"
                                                                        id="speaker">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-5 align-items-center mb-2 "
                                                                style="margin-top: 15px;">
                                                                <div class="form-control">
                                                                    <label for="Attendees" class="form-label"
                                                                        style="font-weight: bold;"> Attendees:</label>
                                                                    <div class="col-lg-10" style="font-size: 17px;">
                                                                        <div class="form-check form-check-inline">
                                                                            <input class="form-check-input"
                                                                                type="checkbox" value="1"
                                                                                id="chbBPs" name="chbBPs">
                                                                            <label class="form-check-label "
                                                                                for="chbBPs">
                                                                                BPs
                                                                            </label>
                                                                        </div>
                                                                        <div class="form-check  form-check-inline">
                                                                            <input class="form-check-input"
                                                                                type="checkbox" value="1"
                                                                                id="chbEUs" name="chbEUs">
                                                                            <label class="form-check-label"
                                                                                for="chbEUs">
                                                                                EUs
                                                                            </label>
                                                                        </div>
                                                                        <div class="form-check form-check-inline">
                                                                            <input class="form-check-input"
                                                                                type="checkbox" value="1"
                                                                                id="chbMSI" name="chbMSI">
                                                                            <label class="form-check-label"
                                                                                for="chbMSI">
                                                                                MSI
                                                                            </label>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>

                                    </div>
                                    <div class="addRemove" id="addRemove">
                                        {{-- Partcipants & Position --}}
                                        <div class="card custom-position">
                                            <div class="card-header custom-bg">
                                                Participants and Positions
                                            </div>
                                            <div class="card-body" id="participants_position">
                                                <div class="row">
                                                    <div class="col-md-5" style="font-weight:bold;">
                                                        <label for="" class="form-label">PARTICIPANT</label>
                                                    </div>

                                                    <div class="col-md-5" style ="font-weight:bold;">
                                                        <label for="validationServer12"
                                                            class="form-label">POSITION</label>
                                                    </div>
                                                </div>
                                                <div id="participantsInputsContainer" class="row">
                                                    <!-- Dynamic participant name fields will be appended here -->
                                                </div>
                                            </div>

                                        </div>

                                        {{-- Customer requirements --}}
                                        <div class="card custom-position" id="">
                                            <div class="card-header custom-bg">
                                                I. Customer Requirements
                                            </div>

                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="form-group">
                                                        <label for="customerRequirementsTextarea">Customer
                                                            Requirements:</label>
                                                        <textarea class="form-control" id="customerRequirementsTextarea" rows="3"
                                                            placeholder="Enter Customer Requirements"></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        {{-- Activity Done --}}
                                        <div class="card custom-position" id="">
                                            <div class="card-header custom-bg">
                                                II. Activity Done
                                            </div>

                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="form-group">
                                                        <label for="actDoneTextarea">Activity Done:</label>
                                                        <textarea class="form-control" id="actDoneTextarea" rows="3" placeholder="Enter Activity"></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        {{-- Agreements --}}
                                        <div class="card custom-position" id="">
                                            <div class="card-header custom-bg">
                                                III. Agreements
                                            </div>

                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="form-group">
                                                        <label for="AgreementsTextarea"> Agreements:</label>
                                                        <textarea class="form-control" id="AgreementsTextarea" rows="3" placeholder="Enter Agreements"></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- Action Plan --}}
                                        <div class="card custom-position" id="">
                                            <div class="card-header custom-bg">
                                                IV. Action Plan / Recommendation
                                            </div>

                                            <div class="card-body">
                                                <div class="row  cloned-action-plan-recommendation">
                                                    <div class="col-md-3">
                                                        <div class="participant-container mb-3">
                                                            <label for="validationServer12" class="form-label">Starting
                                                                Date:</label>
                                                            <div class="input-group">
                                                                <input type="text" class="form-control email-input"
                                                                    id="startingDate" placeholder="Enter Starting Date"
                                                                    value="" required>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-4">
                                                        <div class="position-container mb-3">
                                                            <label for="validationServer12"
                                                                class="form-label">Details:</label>
                                                            <div class="input-group">
                                                                <input type="text" class="form-control email-input"
                                                                    placeholder="Enter Details" value="" required
                                                                    id="detailsActionPlan">
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-3">
                                                        <div class="position-container mb-3">
                                                            <label for="validationServer12"
                                                                class="form-label">Owner:</label>
                                                            <div class="input-group">
                                                                <input type="text" class="form-control email-input"
                                                                    placeholder="Enter Owner" value="" required
                                                                    id="ownerActionPlan">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                    <div id="tempDiv">

                                        <div>
                                            <div id = "attachment">
                                                <div class="col d-flex align-items-center gap-3 custom-position">
                                                    <label class="form-label" for="fetchFile"
                                                        id="fetchFile"><b>Attachments:<b></label>
                                                </div>

                                                <div class="col-md-5 d-flex align-items-center gap-6"
                                                    style="margin-top: 10px;" id="addAttachment">
                                                    <label class="form-label col-md-5" for="customFile"><b>Add
                                                            Attachments:<b></label>
                                                    <input type="file" class="form-control" id="customFile">
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>

                            </div>


                        </div>

                    </div>
                    <div class="d-flex justify-content-center gap-2 custom-position">
                        <button type="button" class="btn btn-danger" id="editCert">Edit</button>
                        <button type="button" class="btn btn-primary">Forward</button>
                        <button type="button" class="btn btn-warning">Clone</button>

                    </div>
                    <div class="modal-footer custom-position">
                        <p class="text-center">
                            © 2018 Copyright MSI-ECS Phils. All rights reserved.
                        </p>
                    </div>
                </div>



            </div>

        </div>
    </div>






    <!-- Include jQuery before other scripts -->

    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

    <!-- Include DataTables JavaScript -->
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>

    <!-- DataTables Buttons Extension -->
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.colVis.min.js"></script>

    <!-- Include your script.js file -->
    <script src="{{ asset('assets/tab-exp-center/exp-centerScript.js') }}"></script>
@endsection
