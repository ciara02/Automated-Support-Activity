<!-- Display Modal -->
<div class="modal fade" id="projectSignOffModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="porjectSignOffModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
      <div class="modal-content">
        <div class="modal-header">
                <div><img src="{{ asset('assets/img/official-logo.png') }}" class="vst-logo ">
                    <p class="status" id="statusVal" style="margin-left:10px;margin-top:10px;">Status: <span id="statusText"></span> </p>
                </div>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <div class="card custom-position">
                <div class="card-header custom-bg">
                    Project Sign-Off
                </div>

                <div class="card-body">
                    <div class="row">
                        <div class="col align-items-center mb-2" style="margin-top: 15px;">
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <div class="input-group-text">Created By:
                                    </div>
                                </div>
                                <input type="text" class="form-control" id="created_by" name="created_by_input">
                            </div>

                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <div class="input-group-text">Project Title:</div>
                                </div>
                                <input type="text" class="form-control" id="project_title" name="project_titleInput" 
                                    value="">
                            </div>
                            
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <div class="input-group-text">Reseller:</div>
                                </div>
                                <input type="text" class="form-control" id="reseller" name="reseller_input" placeholder="Required"
                                    value="">
                            </div>
                                        
                        </div>

                        <div class="col align-items-center mb-2" style="margin-top: 15px;">

                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <div class="input-group-text">Date Created: </div>
                                </div>
                                <input type="date" class="form-control" id="date_Created" name="date_Created"  placeholder="Required">
                            </div>

                            <div class="input-group mb-2">
                                <div class="input-group-prepend">
                                    <div class="input-group-text">End User:</div>
                                </div>
                                <input type="text" class="form-control" id="endUser_input" name="endUser_input" placeholder="Required"
                                    value="">
                            </div>

                        </div>
                    </div>
                </div>
            </div>

            <div class="card custom-position" style="margin-top: 15px;">
                <div class="card-header custom-bg">
                    Deliverables
                </div>
                        <div class="col align-items-center mb-2" style="margin-top: 15px;">
                            <div class="card-body">
                                <div class="row">
                                    <div class="form-group">
                                        <textarea class="form-control" id="DeliverablesTextarea" rows="3" name="Deliverables_Input" placeholder="Required"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
            </div>

            <div class="row input-note  align-items-center" id="attachment" style="margin-top: 15px;">

                <div class="col-md-5">
                    <label for="validationServer12" class="form-label">Attachments:</label>
                    <div class="input-group">
                        <input type="file" class="form-control" id="inputGroupFile04" name="image"
                            aria-describedby="inputGroupFileAddon04" aria-label="Upload">
                    </div>
                </div>

            </div>
            
            <div class="card" style="margin-top: 15px;">
                <div class="card-header">
                    Approvers
                </div>
            
                <div class="card-body d-flex align-items-center gap-2">
                    <div class="col-md-2">
                        <div class="participant-container mb-3 ">
                            <label for="validationServer12" class="form-label">Company:</label>
                            <div class="input-group">
                                <input type="text" class="form-control email-input" placeholder="Company" name="company[]">
                            </div>
                        </div>
                    </div>
            
                    <div class="col-md-3">
                        <div class="position-container mb-3 ">
                            <label for="validationServer12" class="form-label">Name:</label>
                            <div class="input-group">
                                <input type="text" class="form-control email-input" placeholder="Name" name="name[]" value="">
                            </div>
                        </div>
                    </div>
            
                    <div class="col-md-2">
                        <div class="position-container mb-3 ">
                            <label for="validationServer12" class="form-label">Position:</label>
                            <div class="input-group">
                                <input type="text" class="form-control email-input" placeholder="Position" name="position[]" value="">
                            </div>
                        </div>
                    </div>
            
                    <div class="col-md-3">
                        <div class="position-container mb-3 ">
                            <label for="validationServer12" class="form-label">Email Address:</label>
                            <div class="input-group">
                                <input type="text" class="form-control email-input" placeholder="Email Address" name="emailAdd[]" value="">
                            </div>
                        </div>
                    </div>
            
                    <div class="col-md-2 d-flex align-items-center gap-2 mt-3" >
                        <button class="btn btn-success add-field" type="button">Add</button>
                        <button class="btn btn-danger remove-field" type="button">Remove</button>
                    </div>
                </div>
            </div>
            
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="button" class="btn btn-primary">Understood</button>
        </div>
      </div>
    </div>
  </div>