
    <!-- Display Modal -->
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModal" aria-hidden="true">
        <div class="modal-dialog  modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModal">Activity Report</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="Reports">
                <p class="report" id="report_category">Report: <span class="report"></span></p>
                <p class="status" id="report_status">Status: <span class="status"></span></p>
                <p class="proj_name" id="project">Project Name: <span class="proj_name"></span></p>
                <p class="proj_type" id="project_type">Project Type: <span class="proj_type"></span></p>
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
                                    <input type="text" class="form-control" class="Activity_details" id="Activity_details" value=""
                                        required>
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
                                        placeholder="" value="" required>
                                </div>

                                <div class="col-md-4 d-flex align-items-center gap-2">
                                    <label for="validationServer12" class="form-label">Copy To:</label>
                                    <input type="text" class="form-control" id="validationServer12"
                                        placeholder="" value="" required>
                                </div>

                                <div class="col-md-4 d-flex align-items-center gap-2 mt-2">
                                    <label for="validationServer12" class="form-label">Date Needed:</label>
                                    <input type="date" class="form-control" id="validationServer12"
                                        placeholder="" value="" required>
                                </div>

                                <div class="col-md-8 d-flex align-items-center gap-2 mt-2">
                                    <label for="validationServer12" class="form-label">Special Instruction:</label>
                                    <textarea class="form-control" id="exampleFormControlTextarea1" rows="3"></textarea>
                                </div>

                                <div class="col-md-4 d-flex align-items-center gap-2 mt-2">
                                    <label for="Ref_No" class="form-label">Reference Number:</label>

                                    <input type="text" class="form-control" id="Ref_No"
                                        placeholder="" value="" required readonly>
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
                                    <input type="text" class="form-control" id="Reseller"
                                        value="" required>
                                </div>

                                <div class="col-md-4 d-flex align-items-center gap-2">
                                    <label for="validationServer11" class="form-label">Resellers Contact #:</label>
                                    <input type="text" class="form-control" id="validationServer11"
                                        value="" required>
                                </div>

                                <div class="col-md-4 d-flex align-items-center gap-2">
                                    <label for="validationServer12" class="form-label">Resellers Email:</label>
                                    <input type="text" class="form-control" id="validationServer12"
                                        value="" required>
                                </div>

                                <div class="col-md-4 d-flex align-items-center gap-2 mt-2">
                                    <label for="validationServer12" class="form-label">End User:</label>
                                    <input type="text" class="form-control" id="validationServer12"
                                        placeholder="" value="" required>
                                </div>

                                <div class="col-md-4 d-flex align-items-center gap-2 mt-2">
                                    <label for="validationServer12" class="form-label">End User Contact #:</label>
                                    <input type="text" class="form-control" id="validationServer12"
                                        placeholder="" value="" required>
                                </div>

                                <div class="col-md-4 d-flex align-items-center gap-2 mt-2">
                                    <label for="validationServer12" class="form-label">End User Email:</label>
                                    <input type="text" class="form-control" id="validationServer12"
                                        placeholder="" value="" required>
                                </div>

                                <div class="col-md-12 d-flex align-items-center gap-2 mt-2">
                                    <label for="validationServer12" class="form-label">End User Location:</label>
                                    <input type="text" class="form-control" id="validationServer12"
                                        placeholder="" value="" required>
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
                                    <input type="text" class="form-control" id="act_date"
                                        value="" readonly required>
                                </div>

                                <div class="col-md-4 d-flex align-items-center gap-2">
                                    <label for="Activity_Type" class="form-label">Activity Type:</label>
                                    <select class="form-select" id="Activity_Type"
                                        aria-describedby="Activity_Type" required>
                                        <option selected disabled value="">Choose</option>
                                    </select>
                                </div>

                                <div class="col-md-4 d-flex align-items-center gap-2">
                                    <label for="Activity_Type" class="form-label">Activity Type:</label>
                                    <select class="form-select" id="Activity_Type" aria-describedby="Activity_Type" required>
                                        <option selected disabled value="">Choose</option>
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

                                <div class="col-md-4 d-flex align-items-center gap-2 mt-2">
                                    <label for="product_line" class="form-label">Product Line:</label>
                                    <select class="form-control" id="product_line" value="" required>
                                        <!-- Options will be dynamically populated -->
                                    </select>
                                </div>

                                <div class="col-md-4 d-flex align-items-center gap-2  mt-2">
                                    <label for="prod_code" class="form-label">Product Code:</label>
                                    <input type="text" class="form-control" id="prod_code" placeholder=""
                                        value="" required disabled>
                                </div>

                                <div class="col-md-4 d-flex align-items-center gap-2  mt-2">
                                    <label for="time_expected" class="form-label">Time Expected From Client:</label>
                                    <select class="form-select get_time" id="time_expected"
                                        aria-describedby="time_expected" required>

                                    </select>
                                </div>


                                <div class="col-md-4 d-flex align-items-center gap-2  mt-2">
                                    <label for="time_reported" class="form-label">Time Reported to Client:</label>
                                    <select class="form-select get_time" id="time_reported"
                                        aria-describedby="time_reported" required>


                                    </select>
                                </div>


                                <div class="col-md-4 d-flex align-items-center gap-2  mt-2">
                                    <label for="time_exited" class="form-label">Time Exited From Client:</label>
                                    <select class="form-select get_time" id="time_exited"
                                        aria-describedby="time_exited" required>

                                    </select>
                                </div>

                                <div class="col-md-4 d-flex align-items-center gap-2  mt-2">
                                    <label for="venue" class="form-label">Venue:</label>
                                    <input type="text" class="form-control" id="venue" placeholder=""
                                        value="" required>
                                </div>

                                <div class="col-md-4 d-flex align-items-center gap-2  mt-2">
                                    <label for="Engineer" class="form-label">Engineer:</label>
                                    <select class="form-control" id="Engineer" name="Engineer" multiple="multiple"
                                    required></select>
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
                                            <input type="text" class="form-control email-input" placeholder="Enter Participant" value="" required>
                                        </div>
                                    </div>
                                </div>
                    
                                <div class="col-md-5">
                                    <div class="position-container mb-3">
                                        <label for="validationServer12" class="form-label">Position:</label>
                                        <div class="input-group">
                                            <input type="text" class="form-control email-input" placeholder="Enter Position" value="" required>
                                        </div>
                                    </div>
                                </div>
                    
                                <div class="col-md-2 d-flex justify-content-center align-items-center gap-2 lower-buttons">
                                    <button class="btn btn-success add-new-field" type="button" style="width: 100px; height:50px !important;">Add</button>
                                    <button class="btn btn-danger remove-new-field" type="button" style="display: none; width: 100px; height:50px !important;">Remove</button>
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
                                    <label for="exampleFormControlTextarea1"> Enter Customer Requirements:</label>
                                    <textarea class="form-control" id="exampleFormControlTextarea1" rows="3"></textarea>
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
                                    <label for="exampleFormControlTextarea1"> Enter Activity:</label>
                                    <textarea class="form-control" id="exampleFormControlTextarea1" rows="3"></textarea>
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
                                    <label for="exampleFormControlTextarea1"> Enter Agreements:</label>
                                    <textarea class="form-control" id="exampleFormControlTextarea1" rows="3"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
        
                    <div class="card mt-3" id="action_plan_recommendation">
                        <div class="card-header">IV. Action Plan / Recommendation</div>
                        <div class="card-body">
                            <div class="row cloned-action-plan-recommendation">
                                <!-- Starting Date -->
                                <div class="col-md-3">
                                    <div class="participant-container mb-3">
                                        <label class="form-label">Starting Date:</label>
                                        <div class="input-group">
                                            <input type="text" class="form-control" placeholder="Enter Starting Date" value="" required>
                                        </div>
                                    </div>
                                </div>
                    
                                <!-- Details -->
                                <div class="col-md-4">
                                    <div class="position-container mb-3">
                                        <label class="form-label">Details:</label>
                                        <div class="input-group">
                                            <input type="text" class="form-control" placeholder="Enter Details" value="" required>
                                        </div>
                                    </div>
                                </div>
                    
                                <!-- Owner -->
                                <div class="col-md-3">
                                    <div class="position-container mb-3">
                                        <label class="form-label">Owner:</label>
                                        <div class="input-group">
                                            <input type="text" class="form-control" placeholder="Enter Owner" value="" required>
                                        </div>
                                    </div>
                                </div>
                    
                                <!-- Add/Remove Buttons -->
                                <div class="col-md-2 d-flex justify-content-center align-items-center gap-2 lower-buttons">
                                    <button class="btn btn-success add-field" type="button" style="width: 100px; height:50px !important;">Add</button>
                                    <button class="btn btn-danger remove-field" type="button" style="width: 100px; height:50px !important;">Remove</button>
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
                        <button type="button" class="btn btn-primary">Edit</button>
                        <button type="button" class="btn btn-warning">Forward</button>
                        <button type="button" class="btn btn-info">Clone</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>

                </div>

            </div>
        </div>
    </div>


    