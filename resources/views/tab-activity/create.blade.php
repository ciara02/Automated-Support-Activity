@extends('layouts.base')
@section('content')
    <link href="{{ asset('assets/tab-activity/newproj.css') }}" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-6 col-md-4 mb-3 mt-3">
                <div class="dropdown">
                    <label for="reportDropdown">Report:</label>
                    <select class="form-control act_dropdrown" id="reportDropdown" data-bs-toggle="dropdown"
                        aria-haspopup="true" aria-expanded="false">
                        <option value="" selected>--Select Report--</option>
                        <option value="Support Request">Support Request</option>
                        <option value="iSupport Services">iSupport Services</option>
                        <option value="Client Calls">Client Calls</option>
                        <option value="Internal Enablement">Internal Enablement</option>
                        <option value="Partner Enablement/Recruitment">Partner Enablement/Recruitment</option>
                        <option value="Supporting Activity">Supporting Activity</option>
                        <option value="Skills Development">Skills Development</option>
                        <option value="Others">Others</option>
                    </select>
                </div>
            </div>

            <div class="col-6 col-md-4 mb-3 mt-3">
                <div class="dropdown proj_type_dropdown"> <!-- Add the class proj_type_dropdown -->
                    <label for="projectTypeDropdown">Project Type:</label>
                    <select class="form-control" id="projtype_button" disabled data-bs-toggle="dropdown"
                        aria-haspopup="true" aria-expanded="false">
                        <option value="" selected>--Select Project Type--</option>
                        <option value="Implementation">Implementation</option>
                        <option value="Maintenance Agreement">Maintenance Agreement</option>
                    </select>
                </div>
            </div>


        </div>
        <div class="row justify-content-center">
            <div class="col-6 col-md-4 mb-3">
                <div class="dropdown">
                    <label for="statusDropdown">Status:</label>
                    <select class="form-control act_dropdrown" id="statusDropdown" data-bs-toggle="dropdown"
                        aria-haspopup="true" aria-expanded="false">
                        <option value="" selected>--Select Status--</option>
                        <option value="pending">Pending</option>
                        <option value="cancelled">Cancelled</option>
                        <option value="creating">Activity Report Being Created</option>
                        <option value="completed">Completed</option>
                    </select>
                </div>
            </div>


            <div class="col-6 col-md-4 mb-3">
                <div class="dropdown">
                    <label for="projectNameDropdown">Project Name:</label>
                    <select class="form-control custom-drop-down" id="myDropdown" disabled data-bs-toggle="dropdown"
                        aria-haspopup="true" aria-expanded="false">
                        <option value="" selected>--Select Project Name--</option>

                    </select>
                </div>
            </div>
        </div>
    </div>



    {{-- ------------------------------------------------------------------------------------------ --}}
    <div class="container ">
        <form class="row g-3 mt-3">

            <p style="text-align: right">ASA Reference Number: <span class="refno">{{ $asaNumber }}</span></p>

            <div id="act_form">
                <div class="col-md-12 d-flex align-items-center gap-3" id="activityForm" style="display: hidden">
                    <label for="validationServer10" class="form-label ">Activity:</label>
                    <input type="text" class="form-control" id="activityinput" value="" required>
                </div>
            </div>

            {{-- ------------------------------------------------------------------------------------------ --}}
            <div class="card" id="act_details" style="display: none">
                <div class="card-header">
                    Activity Details
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 d-flex align-items-center gap-2">
                            <label for="validationServer10" class="form-label">Requester:</label>
                            <input type="text" class="form-control" id="validationServer10"
                                value="{{ Auth::user()->name }}" required readonly>
                        </div>


                        <div class="col-md-4 d-flex align-items-center gap-2">
                            <label for="engineers" class="form-label">Product Engineers Only:</label>
                            <select class="form-control" id="engineers" name="engineers" multiple="multiple"
                                required></select>
                        </div>

                        <div class="col-md-4 d-flex align-items-center gap-2">
                            <label for="validationServer12" class="form-label">Date Filed:</label>
                            <input type="text" class="form-control" id="validationServer12"
                                value="{{ now()->format('Y-m-d') }}" required readonly>
                        </div>

                        <div class="col-md-4 d-flex align-items-center gap-2 mt-2">
                            <label for="validationServer12" class="form-label">Activity:</label>
                            <input type="text" class="form-control" id="validationServer12"
                                placeholder="Enter MSI if Internal Enablement" value="" required>
                        </div>

                        <div class="col-md-4 d-flex align-items-center gap-2">
                            <label for="send_copy_to" class="form-label">Copy to:</label>
                            <select class="form-control" id="send_copy_to" name="send_copy_to" multiple="multiple"
                                required></select>
                        </div>

                        <div class="col-md-4 d-flex align-items-center gap-2 mt-2">
                            <label for="validationServer12" class="form-label">Date Needed:</label>
                            <input type="date" class="form-control" id="validationServer12" placeholder=""
                                value="" required>
                        </div>

                        <div class="col-md-8 d-flex align-items-center gap-2 mt-2">
                            <label for="validationServer12" class="form-label">Special Instruction:</label>
                            <input type="text" class="form-control" id="validationServer12" placeholder=""
                                value="" required>
                        </div>

                        <div class="col-md-4 d-flex align-items-center gap-2 mt-2">
                            <label for="validationServer12" class="form-label">Reference Number:</label>

                            <input type="text" class="form-control" id="validationServer12" placeholder=""
                                value="{{ $asaNumber }}" required readonly>
                        </div>

                    </div>
                </div>
            </div>



            {{-- ------------------------------------------------------------------------------------------ --}}
            <div class="card" id="contract_details">
                <div class="card-header">
                    Contract Details
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 d-flex align-items-center gap-2">
                            <label for="validationServer10" class="form-label">Resellers:</label>
                            <input type="text" class="form-control" id="validationServer10" value="" required>
                        </div>

                        <div class="col-md-4 d-flex align-items-center gap-2">
                            <label for="validationServer11" class="form-label">Resellers Contact #:</label>
                            <input type="text" class="form-control" id="validationServer11" value="" required>
                        </div>

                        <div class="col-md-4 d-flex align-items-center gap-2">
                            <label for="validationServer12" class="form-label">Resellers Email:</label>
                            <input type="text" class="form-control" id="validationServer12" value="" required>
                        </div>

                        <div class="col-md-4 d-flex align-items-center gap-2 mt-2">
                            <label for="validationServer12" class="form-label">End User:</label>
                            <input type="text" class="form-control" id="validationServer12"
                                placeholder="Enter MSI if Internal Enablement" value="" required>
                        </div>

                        <div class="col-md-4 d-flex align-items-center gap-2 mt-2">
                            <label for="validationServer12" class="form-label">End User Contact #:</label>
                            <input type="text" class="form-control" id="validationServer12" placeholder=""
                                value="" required>
                        </div>

                        <div class="col-md-4 d-flex align-items-center gap-2 mt-2">
                            <label for="validationServer12" class="form-label">End User Email:</label>
                            <input type="text" class="form-control" id="validationServer12" placeholder=""
                                value="" required>
                        </div>

                        <div class="col-md-12 d-flex align-items-center gap-2 mt-2">
                            <label for="validationServer12" class="form-label">End User Location:</label>
                            <input type="text" class="form-control" id="validationServer12" placeholder=""
                                value="" required>
                        </div>

                    </div>
                </div>
            </div>

            {{-- ------------------------------------------------------------------------------------------ --}}
            <div class="card" id="act_summary_report">
                <div class="card-header">
                    Activity Summary Report
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 d-flex align-items-center gap-2">
                            <label for="validationServer10" class="form-label">Activity Date:</label>
                            <input type="text" class="form-control" id="validationServer10"
                            value="{{ now()->format('Y-m-d') }}" readonly required>
                        </div>

                        <div class="col-md-4 d-flex align-items-center gap-2">
                            <label for="validationServer04" class="form-label">Activity Type:</label>
                            <select class="form-select" id="validationServer04"
                                aria-describedby="validationServer04Feedback" required>
                                <option selected disabled value="">Choose</option>
                                <option>Partner Recruitment/Enablement</option>
                                <option>iSupport Demand Gen</option>
                                <option>iSupport Delivery</option>
                            </select>
                        </div>

                        <div class="col-md-4 d-flex align-items-center gap-2">
                            <label for="validationServer04" class="form-label">Program:</label>
                            <select class="form-select" id="validationServer04"
                                aria-describedby="validationServer04Feedback" required>
                                <option selected disabled value="">Choose</option>
                                <option>1</option>
                                <option>2</option>
                            </select>
                        </div>


                        <div class="col-md-4 d-flex align-items-center gap-2  mt-2">
                            <label for="product_line" class="form-label">Product Line:</label>
                            <input type="text" class="form-control" id="product_line" placeholder="" value=""
                                required>
                        </div>

                        <div class="col-md-4 d-flex align-items-center gap-2  mt-2">
                            <label for="prod_code" class="form-label">Product Code:</label>
                            <input type="text" class="form-control" id="prod_code" placeholder="" value=""
                                required disabled>
                        </div>

                        <div class="col-md-4 d-flex align-items-center gap-2  mt-2">
                            <label for="time_expected" class="form-label">Time Expected From Client:</label>
                            <select class="form-select get_time" id="time_expected" aria-describedby="time_expected"
                                required>

                            </select>
                        </div>


                        <div class="col-md-4 d-flex align-items-center gap-2  mt-2">
                            <label for="time_reported" class="form-label">Time Reported to Client:</label>
                            <select class="form-select get_time" id="time_reported" aria-describedby="time_reported"
                                required>


                            </select>
                        </div>


                        <div class="col-md-4 d-flex align-items-center gap-2  mt-2">
                            <label for="time_exited" class="form-label">Time Exited From Client:</label>
                            <select class="form-select get_time" id="time_exited" aria-describedby="time_exited"
                                required>

                            </select>
                        </div>



                        <div class="col-md-4 d-flex align-items-center gap-2  mt-2">
                            <label for="venue" class="form-label">Venue:</label>
                            <input type="text" class="form-control" id="venue" placeholder="" value=""
                                required>
                        </div>

                        <div class="col-md-4 d-flex align-items-center gap-2  mt-2">
                            <label for="validationServer04" class="form-label">Engineer:</label>
                            <select class="form-select" id="validationServer04"
                                aria-describedby="validationServer04Feedback" required>
                                <option selected disabled value="">Choose</option>
                                <option>1</option>
                                <option>2</option>
                            </select>
                        </div>

                        <div class="col-md-8 d-flex align-items-center gap-2  mt-2">
                            <label for="validationServer12" class="form-label">Send Copy To:</label>
                            <input type="text" class="form-control" id="validationServer12"
                                placeholder="Enter email addresses separated by comma, for internal and external contacts"
                                value="" required>
                        </div>

                    </div>
                </div>
            </div>

            {{-- ------------------------------------------------------------------------------------------ --}}

            <div class="card" id="MultiParticipant">
                <div class="card-header">
                    Participants and Positions
                </div>

                <div class="card-body">
                    <div class="row  cloned-fields">
                        <div class="col-md-5">
                            <div class="participant-container mb-3">
                                <label for="validationServer12" class="form-label">Participant:</label>
                                <div class="input-group">
                                    <input type="text" class="form-control email-input"
                                        placeholder="Enter Participant" value="" required>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-5">
                            <div class="position-container mb-3">
                                <label for="validationServer12" class="form-label">Position:</label>
                                <div class="input-group">
                                    <input type="text" class="form-control email-input" placeholder="Enter Position"
                                        value="" required>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-2 d-flex justify-content-center gap-2">
                            <button class="btn btn-success add-field" type="button">Add</button>
                            <button class="btn btn-danger remove-field" type="button">Remove</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card" id="customer_req">
                <div class="card-header">
                    I. Customer Requirements
                </div>

                <div class="card-body">
                    <div class="row">
                        <div class="form-group">
                            <label for="exampleFormControlTextarea1"> Enter Customer Requirements:</label>
                            <textarea class="form-control" id="exampleFormControlTextarea1" rows="3"></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card" id="act_done">
                <div class="card-header">
                    II. Activity Done
                </div>

                <div class="card-body">
                    <div class="row">
                        <div class="form-group">
                            <label for="exampleFormControlTextarea1"> Enter Activity:</label>
                            <textarea class="form-control" id="exampleFormControlTextarea1" rows="3"></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card" id="agreements">
                <div class="card-header">
                    III. Agreements
                </div>

                <div class="card-body">
                    <div class="row">
                        <div class="form-group">
                            <label for="exampleFormControlTextarea1"> Enter Agreements:</label>
                            <textarea class="form-control" id="exampleFormControlTextarea1" rows="3"></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card" id="act_plan_recommendation">
                <div class="card-header">
                    IV. Action Plan / Recommendation
                </div>

                <div class="card-body">
                    <div class="row  cloned-action-plan-recommendation">
                        <div class="col-md-3">
                            <div class="participant-container mb-3">
                                <label for="validationServer12" class="form-label">Starting Date:</label>
                                <div class="input-group">
                                    <input type="text" class="form-control email-input"
                                        placeholder="Enter Starting Date" value="" required>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="position-container mb-3">
                                <label for="validationServer12" class="form-label">Details:</label>
                                <div class="input-group">
                                    <input type="text" class="form-control email-input" placeholder="Enter Details"
                                        value="" required>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="position-container mb-3">
                                <label for="validationServer12" class="form-label">Owner:</label>
                                <div class="input-group">
                                    <input type="text" class="form-control email-input" placeholder="Enter Owner"
                                        value="" required>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-2 d-flex justify-content-center gap-2">
                            <button class="btn btn-success add-field" type="button">Add</button>
                            <button class="btn btn-danger remove-field" type="button">Remove</button>
                        </div>
                    </div>
                </div>
            </div>


            <div class="row input-note  align-items-center" id="attachment">
                {{-- <div class="col-md-5" style="display: none;"> --}}
                <div class="col-md-5">
                    <div class="input-group">
                        <input type="file" class="form-control" id="inputGroupFile04"
                            aria-describedby="inputGroupFileAddon04" aria-label="Upload">
                    </div>
                </div>

                <div class="col-md-5">
                        <small class="text">Note: The file should be less than 10MB.</small>
                </div>
            </div>

            <div class="row mt-3 cancel justify-content-center d-flex gap-2">

                <button class="btn btn-danger" style="width: fit-content" type="submit">Cancel</button>

                <button class="btn btn-primary" style="width: fit-content" type="submit">Submit form</button>

            </div>



        </form>
    </div>

    <!-- Include jQuery before other scripts -->
    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>

    <!-- Include DataTables JavaScript -->
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>

    <!-- Include DataTables Bootstrap 5 Integration -->
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>



    <script src="{{ asset('assets/tab-activity/script.js') }}"></script>
@endsection
