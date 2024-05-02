<!-- Display Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModal" aria-hidden="true">
    <div class="modal-dialog  modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModal">Activity Report</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>

            </div>

            <div class="Reports">
                <p class="report" id="report_category"><b>Original Report Details</b></span></p>
                <p class="report" id="report_category">Report: <span class="report" name = "report"></span></p>
                <p class="status" id="report_status">Status: <span class="status" name = "status"></span></p>
                <p class="proj_name" id="project">Project Name: <span class="proj_name" name = "project_name"></span>
                </p>
                <p class="proj_type" id="project_type">Project Type: <span class="proj_type"
                        name = "project_type"></span></p>
                <p class="reference_no" id="reference_no">Reference No: <span class="reference_no"
                        name = "reference_number"></span></p>
            </div>

            <div class="modal-header">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-6 col-md-4 mb-3 mt-3">
                            <div class="dropdown">
                                <label for="reportDropdown1">Report:</label>
                                <select class="form-control act_dropdrown" id="reportDropdown1"
                                    data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"
                                    name="report_Dropdown_Input" disabled required>
                                    <option class="" value="" selected>--Select Report--</option>
                                    <option value="Support Request" class="SupportRequest">Support Request</option>
                                    <option value="iSupport Services" class="iSupportServices">iSupport Services</option>
                                    <option value="Client Calls" class="Client Calls">Client Calls</option>
                                    <option value="Internal Enablement" class="InternalEnablement">Internal Enablement</option>
                                    <option value="Partner Enablement/Recruitment" class="PartnerEnablement/Recruitment">Partner Enablement/Recruitment</option>
                                    <option value="Supporting Activity" class="SupportingActivity">Supporting Activity</option>
                                    <option value="Skills Development" class="SkillsDevelopment">Skills Development</option>
                                    <option value="Others" class="Others">Others</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-6 col-md-4 mb-3 mt-3">
                            <div class="dropdown proj_type_dropdown">
                                <label for="projectTypeDropdown">Project Type:</label>
                                <select class="form-control" id="projtype_button1" disabled data-bs-toggle="dropdown"
                                    aria-haspopup="true" aria-expanded="false" name="projectType_Dropdown_Input">
                                    <option value="" selected>--Select Project Type--</option>
                                    <option value="Implementation" class="Implementation">Implementation</option>
                                    <option value="Maintenance Agreement" class="Maintenance Agreement">Maintenance Agreement</option>
                                </select>
                            </div>
                        </div>


                    </div>
                    <div class="row justify-content-center">
                        <div class="col-6 col-md-4 mb-3">
                            <div class="dropdown">
                                <label for="statusDropdown">Status:</label>
                                <select class="form-control act_dropdrown" id="statusDropdown1"
                                    data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"
                                    name="status_Dropdown_Input" disabled  required>
                                    <option value="" selected>--Select Status--</option>
                                    <option value="Pending" class="pending">Pending</option>
                                    <option value="Cancelled" class="cancelled">Cancelled</option>
                                    <option value="Activity Report being created" class="creating">Activity Report being created</option>
                                    <option value="Completed" class="completed">Completed</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="col-6 col-md-4 mb-3">
                            <div class="dropdown">
                                <label for="projectNameDropdown">Project Name:</label>
                                <select class="form-control custom-drop-down" id="myDropdown1" disabled
                                    data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <option value="" selected>--Select Project Name--</option>
                                </select>
                            </div>
                        </div>
                        

                    </div>
                </div>
            </div>

            <div class="modal-body">
                <div class="card " id="quick_addActivity1">
                    <div class="card-header">
                        Activity
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12 align-items-center mb-2" class="activityForm" style="">
                                <label for="Activity_details" class="form-label ">Activity:</label>
                                <input type="text" class="form-control" class="Activity_details"
                                    id="Activity_details" value="" name="activity" required>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mt-3" id="activity_details" style="">
                    <div class="card-header">
                        Activity Details
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4 d-flex align-items-center gap-2">
                                <label for="act_details_requester" class="form-label">Requester:</label>
                                <input type="text" class="form-control" id="act_details_requester" value=""
                                    name = "requester" required readonly>
                            </div>

                            <div class="col-md-4 d-flex align-items-center gap-2">
                                <label for="engineers_modal" class="form-label">Product Engineers Only:</label>
                                <select class="form-control" id="engineers_modal" name="engineers_modal"
                                    multiple="multiple" required></select>
                            </div>

                            <div class="col-md-4 d-flex align-items-center gap-2">
                                <label for="Date_Filed" class="form-label">Date Filed:</label>
                                <input type="text" class="form-control" id="Date_Filed" value="" required
                                    readonly>
                            </div>

                            <div class="col-md-4 d-flex align-items-center gap-2 mt-2">
                                <label for="act_details_activity" class="form-label">Activity:</label>
                                <input type="text" class="form-control" id="act_details_activity" placeholder=""
                                    value="" required>
                            </div>

                            <div class="col-md-4 d-flex align-items-center gap-2">
                                <label for="send_copy_to1" class="form-label">Copy To:</label>
                                <input type="text" class="form-control" id="send_copy_to1" placeholder=""
                                    value="" required>
                            </div>

                            <div class="col-md-4 d-flex align-items-center gap-2 mt-2">
                                <label for="Date_Needed" class="form-label">Date Needed:</label>
                                <input type="date" class="form-control" id="Date_Needed" placeholder=""
                                    value="" required>
                            </div>

                            <div class="col-md-8 d-flex align-items-center gap-2 mt-2">
                                <label for="special_instruction" class="form-label">Special Instruction:</label>
                                <textarea class="form-control" id="special_instruction" rows="3"></textarea>
                            </div>

                            <div class="col-md-4 d-flex align-items-center gap-2 mt-2">
                                <label for="Ref_No" class="form-label">Reference Number:</label>
                                <input type="text" class="form-control" id="Ref_No" placeholder=""
                                    value="" required readonly>
                            </div>

                        </div>
                    </div>
                </div>


                <div class="card mt-3" id="Contract_Details">
                    <div class="card-header">
                        Contract Details
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4 d-flex align-items-center gap-2">
                                <label for="Reseller" class="form-label">Resellers:</label>
                                <input type="text" class="form-control" id="Reseller" value="" required>
                            </div>

                            <div class="col-md-4 d-flex align-items-center gap-2">
                                <label for="reseller_contact_info" class="form-label">Resellers Contact #:</label>
                                <input type="text" class="form-control" id="reseller_contact_info" value=""
                                    required>
                            </div>

                            <div class="col-md-4 d-flex align-items-center gap-2">
                                <label for="reseller_phone_email" class="form-label">Resellers Phone/Email:</label>
                                <input type="text" class="form-control" id="reseller_phone_email" value=""
                                    required>
                            </div>

                            <div class="col-md-4 d-flex align-items-center gap-2 mt-2">
                                <label for="end_user_name" class="form-label">End User:</label>
                                <input type="text" class="form-control" id="end_user_name" placeholder=""
                                    value="" required>
                            </div>

                            <div class="col-md-4 d-flex align-items-center gap-2 mt-2">
                                <label for="end_user_contact" class="form-label">End User Contact #:</label>
                                <input type="text" class="form-control" id="end_user_contact" placeholder=""
                                    value="" required>
                            </div>

                            <div class="col-md-4 d-flex align-items-center gap-2 mt-2">
                                <label for="end_user_email" class="form-label">End User Email:</label>
                                <input type="text" class="form-control" id="end_user_email" placeholder=""
                                    value="" required>
                            </div>

                            <div class="col-md-12 d-flex align-items-center gap-2 mt-2">
                                <label for="end_user_loc" class="form-label">End User Location:</label>
                                <input type="text" class="form-control" id="end_user_loc" placeholder=""
                                    value="" required>
                            </div>

                        </div>
                    </div>
                </div>

                <div class="card mt-3" id="Act_summary_report">
                    <div class="card-header">
                        Activity Summary Report
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4 d-flex align-items-center gap-2">
                                <label for="act_date" class="form-label">Activity Date:</label>
                                <input type="text" class="form-control" id="act_date" value=""
                                    name="activity_date" readonly required>
                            </div>

                            <div class="col-md-4 d-flex align-items-center gap-2 mt-2">
                                <label for="Activity_Type" class="form-label">Activity Type:</label>
                                <select class="form-control" id="Activity_Type" value="" required> </select>
                                <!-- Options will be dynamically populated -->
                            </div>

                            <div class="col-md-4 d-flex align-items-center gap-2 mt-2">
                                <label for="program" class="form-label">Program:</label>
                                <select class="form-control" id="program" required>
                                    <!-- Options will be dynamically populated -->
                                </select>
                            </div>

                            <div class="col-md-4 d-flex align-items-center gap-2 mt-2">
                                <label for="product_line" class="form-label">Product Line:</label>
                                <select class="form-control" id="product_line" required> </select>
                                <!-- Options will be dynamically populated -->
                            </div>
                            <input type="hidden" id="product_line_input" name="productLines">

                            <div class="col-md-4 d-flex align-items-center gap-2 mt-2">
                                <label for="time_expected" class="form-label">Time Expected From Client:</label>
                                <select class="form-control get_time_expected" id="time_expected"
                                    name="time_expected" required> </select>
                                </select>
                                <!-- Options will be dynamically populated -->
                            </div>
                            <input type="hidden" name="time_expected_id" id="time_expected_id">


                            <div class="col-md-4 d-flex align-items-center gap-2  mt-2">
                                <label for="time_reported" class="form-label">Time Reported to Client:</label>
                                <select class="form-select get_time" id="time_reported"
                                    aria-describedby="time_reported" required></select>
                            </div>
                            <input type="hidden" name="time_reported_id" id="time_reported_id">


                            <div class="col-md-4 d-flex align-items-center gap-2  mt-2">
                                <label for="time_exited" class="form-label">Time Exited From Client:</label>
                                <select class="form-select get_time" id="time_exited" aria-describedby="time_exited"
                                    required>

                                </select>
                            </div>
                            <input type="hidden" name="time_exited_id" id="time_exited_id">

                            <div class="col-md-4 d-flex align-items-center gap-2  mt-2">
                                <label for="engineers_modal_two" class="form-label">Engineer:</label>
                                <select class="form-control" id="engineers_modal_two" name="engineers_modal_two"
                                    multiple="multiple" required></select>
                            </div>

                            <div class="col-md-4 d-flex align-items-center gap-2  mt-2">
                                <label for="venue" class="form-label">Venue:</label>
                                <textarea class="form-control" id="venue" rows="3"></textarea>
                            </div>

                            <div class="col-md-12 d-flex align-items-center gap-2 mt-2">
                                <label for="exampleFormControlTextarea1"> Send Copy To:</label>
                                <textarea class="form-control" id="exampleFormControlTextarea1"
                                    placeholder="Enter email addresses separated by comma, for internal and external contacts" rows="3"></textarea>
                            </div>

                        </div>
                    </div>
                </div>

                {{-- ------------------------------------------------------------------------------------------ --}}

                <div class="card mt-3" id="Participant_Position">
                    <div class="card-header">
                        Participants and Positions
                    </div>

                    <div class="card-body mt-3">
                        <div class="row cloned-new-fields">
                            <div class="col-md-5">
                                <div class="participant-container mb-3">
                                    <label for="validationServer12" class="form-label">Participant:</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" placeholder="Enter Participant"
                                            id="participant" value="">
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-5">
                                <div class="position-container mb-3">
                                    <label for="validationServer12" class="form-label">Position:</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" placeholder="Enter Position"
                                            id="position" value="">
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-2 d-flex justify-content-center align-items-center gap-2 lower-buttons">
                                <button class="btn btn-success add-new-field" type="button"
                                    style="width: 100px; height:50px !important;">Add</button>
                                <button class="btn btn-danger remove-new-field" type="button"
                                    style="display: none; width: 100px; height:50px !important;">Remove</button>
                            </div>

                        </div>
                    </div>
                </div>



                <div class="card mt-3" id="customer_requirements">
                    <div class="card-header">
                        I. Customer Requirements
                    </div>

                    <div class="card-body">
                        <div class="row">
                            <div class="form-group">
                                <label for="customerReq"> Enter Customer Requirements:</label>
                                <textarea class="form-control" id="customerReq" rows="3"></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mt-3" id="Activity_Done">
                    <div class="card-header">
                        II. Activity Done
                    </div>

                    <div class="card-body">
                        <div class="row">
                            <div class="form-group">
                                <label for="activity_done"> Enter Activity:</label>
                                <textarea class="form-control" id="activity_done" rows="6"></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mt-3" id="Agreements">
                    <div class="card-header">
                        III. Agreements
                    </div>

                    <div class="card-body">
                        <div class="row">
                            <div class="form-group">
                                <label for="Agreements"> Enter Agreements:</label>
                                <textarea class="form-control" id="Agreements" rows="3"></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mt-3" id="action_plan_recommendation">
                    <div class="card-header">IV. Action Plan / Recommendation</div>
                    <div class="card-body">
                        <div class="row cloned-action-plan-recommendation-modal">
                            <!-- Starting Date -->
                            <div class="col-md-3">
                                <div class="participant-container mb-3">
                                    <label class="form-label">Target Date:</label>
                                    <div class="input-group">
                                        <input type="date" class="form-control" id="target_date"
                                            placeholder="Enter Starting Date" value="" required>
                                    </div>
                                </div>
                            </div>

                            <!-- Details -->
                            <div class="col-md-4">
                                <div class="position-container mb-3">
                                    <label class="form-label">Details:</label>
                                    <div class="input-group">
                                        <textarea type="text" class="form-control" id="details" placeholder="Enter Details" rows="3"></textarea>
                                    </div>
                                </div>
                            </div>

                            <!-- Owner -->
                            <div class="col-md-3">
                                <div class="position-container mb-3">
                                    <label class="form-label">Owner:</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" id="owner"
                                            placeholder="Enter Owner" value="" required>
                                    </div>
                                </div>
                            </div>

                            <!-- Add/Remove Buttons -->
                            <div class="col-md-2 d-flex justify-content-center align-items-center gap-2 lower-buttons">
                                <button class="btn btn-success add-field" type="button"
                                    style="width: 100px; height:50px !important;">Add</button>
                                <button class="btn btn-danger remove-field" type="button"
                                    style="width: 100px; height:50px !important;">Remove</button>
                            </div>

                        </div>
                    </div>
                </div>

                <div class=" mt-3 mb-3 row input-note  align-items-center" id="Attachment">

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
                <div class="d-flex justify-content-center gap-2 custom-position">
                    <button type="button" id="editbutton" class="btn btn-primary">Edit</button>
                    <button type="button" id="forwardButton" class="btn btn-warning">Forward</button>
                    <button type="button" id="cloneButton" class="btn btn-info">Clone</button>
                    <button type="button" id="saveCloneButton" class="btn btn-success">Save Clone</button>

                    <button type="button" id="saveButton" class="btn btn-success">Save</button>
                    <button type="button" id="cancelButton" class="btn btn-danger">Cancel</button>

                    <button type="button" id="" class="btn btn-secondary"
                        data-bs-dismiss="modal">Close</button>
                </div>

            </div>

        </div>
    </div>
</div>
