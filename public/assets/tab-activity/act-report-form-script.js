
$(document).ready(function () {

    function toggleInputsParticipant(disabled) {
        $('#participantAndPositionContainer input, #participantAndPositionContainer textarea, #participantAndPositionContainer select').prop('disabled', disabled);
    }

    function toggleInputsActionPlan(disabled) {
        $('#ActionPlan_Recommendation input, #ActionPlan_Recommendation textarea, #ActionPlan_Recommendation select').prop('disabled', disabled);
    }
    ///////////////////////// Auto-Populate Engineeer Dropdown //////////////////////////////
    function setEngineerName(clickedRow = null) {
        var EngrNameValue;
        if (clickedRow) {
            // If a row is clicked in the DataTable
            EngrNameValue = $(clickedRow).find('td').eq(2).text();
        } else {
            // Default to modal's context if no row is clicked
            EngrNameValue = $('#exampleModal').find('td').eq(2).text();
        }

        if (EngrNameValue) {
            var engineerName = EngrNameValue.split(',');
            // Populate the second dropdown with ID #engineers_modal_two
            var engineersDropdownTwo = $('#engineers_modal_two');
            engineersDropdownTwo.empty(); // Clear existing options
            engineerName.forEach(function (value) {
                engineersDropdownTwo.append(new Option(value.trim(), value.trim(), true, true));
            });
            engineersDropdownTwo.trigger('change'); // Update the Select2 dropdown

        }
    }
    ///////////////////////// Auto-Populate Time Reported Dropdown //////////////////////////////
    function setTimeReported(clickedRow = null) {

        var time_reportedvalue;
        if (clickedRow) {
            // If a row is clicked in the DataTable
            time_reportedvalue = $(clickedRow).find('td').eq(3).text();
        } else {
            // Default to modal's context if no row is clicked
            time_reportedvalue = $('#exampleModal').find('td').eq(3).text();
        }

        if (time_reportedvalue) {
            var reportedtime = time_reportedvalue.split(',');
            var time_reported_dropdown = $('#time_reported1');
            time_reported_dropdown.empty(); // Clear existing options
            reportedtime.forEach(function (value) {
                time_reported_dropdown.append(new Option(value.trim(), value.trim(), true, true));
            });
            time_reported_dropdown.trigger('change'); // Update the Select2 dropdown
        }

    }
    ///////////////////////// Auto-Populate Time Exited Dropdown //////////////////////////////
    function setTimeExited(clickedRow = null) {

        var time_exited;
        if (clickedRow) {
            // If a row is clicked in the DataTable
            time_exited = $(clickedRow).find('td').eq(4).text();
        } else {
            // Default to modal's context if no row is clicked
            time_exited = $('#exampleModal').find('td').eq(4).text();
        }

        if (time_exited) {
            var exitedtime = time_exited.split(',');
            var time_exited_dropdown = $('#time_exited1');
            time_exited_dropdown.empty(); // Clear existing options
            exitedtime.forEach(function (value) {
                time_exited_dropdown.append(new Option(value.trim(), value.trim(), true, true));
            });
            time_exited_dropdown.trigger('change'); // Update the Select2 dropdown
        }

    }

    ///////////////////////// Activity Type //////////////////////////////
    function setActivityType(clickedRow = null) {

        var act_type;
        if (clickedRow) {
            // If a row is clicked in the DataTable
            act_type = $(clickedRow).find('td').eq(6).text();
        } else {
            // Default to modal's context if no row is clicked
            act_type = $('#exampleModal').find('td').eq(6).text();
        }

        if (act_type) {
            var activity_type = act_type.split(',');
            var act_type_dropdown = $('#Activity_Type');
            act_type_dropdown.empty(); // Clear existing options
            activity_type.forEach(function (value) {
                act_type_dropdown.append(new Option(value.trim(), value.trim(), true, true));
            });
            act_type_dropdown.trigger('change'); // Update the Select2 dropdown
        }

    }

    // Initialize the DataTable
    $('#datatable1').DataTable();

    function showProgressSpinner() {
        $('#loading-progress').show();
        $('#spinner-text').text('0%');
    }

    // Update the progress spinner
    function updateProgressSpinner(percent) {
        var wholePercent = Math.floor(percent); // Convert to whole number
        $('#spinner-text').text(wholePercent + '%');
    }

    // Hide the progress spinner
    function hideProgressSpinner() {
        $('#loading-progress').hide();
    }


    // Row click event
    $('#datatable1 tbody').on('click', 'tr', function () {
        showProgressSpinner();
        var category = $(this).find('td').eq(5).text();
        var status = $(this).find('td').eq(11).text();
        var referenceNumber = $(this).find('td').eq(1).text();

        var date = $(this).find('td').eq(0).text();
        var act_details = $(this).find('td').eq(8).text();
        var reseller = $(this).find('td').eq(9).text();
        var Venue = $(this).find('td').eq(10).text();
        var productCode = $(this).find('td').eq(13).text();


        $('#report_category .report').text(category);
        $('#reportDropdown1').val(category);

        $('#report_status .status').text(status);
        $('#statusDropdown1').val(status);

        $('#act_date').val(date);
        $('#reference_no .reference_no').text(referenceNumber);
        $('#Activity_details').val(act_details)
        $('#act_details_activity').val(act_details)
        $('#Reseller').val(reseller)
        $('#venue').val(Venue)
        $('#prod_code').val(productCode);
        $('#Ref_No').val(referenceNumber);
        ///////////////////////// Auto-Populate Callout Dropdown Functions //////////////////////////////

        setEngineerName(this);
        setTimeReported(this);
        setTimeExited(this);
        setActivityType(this);

        var ajaxRequests = [];
        var totalRequests = 9; // Total number of AJAX requests
        var completedRequests = 0;

        // Function to update the progress
        function trackProgress() {
            completedRequests++;
            var percentComplete = (completedRequests / totalRequests) * 100;
            updateProgressSpinner(percentComplete);
            if (completedRequests === totalRequests) {
                hideProgressSpinner();
                $('#exampleModal').modal('show'); // Show the modal after all requests are complete
            }
        }
        //////////////////////////////////// Get Project Name and Type ////////////////////////
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        // Get Project Name and Project Type
        ajaxRequests.push($.ajax({
            url: '/tab-activity/index/getProjName',  // update this URL as per your route
            type: 'GET',
            data: { refNo: referenceNumber },
            success: function (response) {
                console.log('Response from server: ', response);
                $('#project .proj_name').text(response.projectName);
                $('#project_type .proj_type').text(response.projectTypeName);

                $('#projtype_button1').val(response.projectTypeName);

                // Display Project Name in Dropdown Button
                var project_name_dropdown = $('#myDropdown1');
                project_name_dropdown.empty();
                project_name_dropdown.append(new Option(response.projectName, response.projectName, true, true));
                project_name_dropdown.trigger('change');
            },
            error: function (xhr, status, error) {
                console.error('AJAX error:', status, error);
            },
            complete: trackProgress
        }));

        // Send Get Contract Details
        ajaxRequests.push($.ajax({
            url: '/tab-activity/index/getContractDetails',  // update this URL as per your route
            type: 'GET',
            data: { refNo: referenceNumber },
            success: function (response) {
                console.log('Response from server: ', response);
                // Set the Contract Details in the modal
                $('#reseller_contact_info').val(response.reseller_contact);
                $('#reseller_phone_email').val(response.reseller_phoneEmail);
                $('#end_user_name').val(response.endUser_name);
                $('#end_user_contact').val(response.endUser_contact);
                $('#end_user_email').val(response.endUser_phoneEmail);
                $('#end_user_loc').val(response.endUser_loc);

                //Activity Details
                $('#act_details_requester').val(response.requester);
                $('#Date_Needed').val(response.date_needed);
                $('#Date_Filed').val(response.date_filed);
                $('#sendcopyto').val(response.send_copy);
                $('#special_instruction').val(response.special_instruction);

                $('#customerReqfield').val(response.cust_requirements);
                $('#activity_donefield').val(response.activity_done.replace(/<br\s*\/?>/g, '\n'));
                $('#Agreementsfield').val(response.agreements);
                $('#ar_id').val(response.ar_id);


            },
            error: function (xhr, status, error) {
                console.error('AJAX error:', status, error);
            },
            complete: trackProgress
        }));

        /////////////////////////////// Get Product Engineer ////////////////////////  
        ajaxRequests.push($.ajax({
            url: '/tab-activity/index/getProdEngr',
            type: 'GET',
            data: { refNo: referenceNumber },
            success: function (response) {
                console.log('Response from server Product Engineer Only: ', response);


                var engineersDropdown = $('#engineers_modal');
                engineersDropdown.empty(); // Clear existing options

                if (response) {
                    // Parse JSON response
                    var engineerNames = response.split(','); // Assuming engineers are comma-separated

                    engineerNames.forEach(function (engineer) {
                        // Append each engineer as an option to the dropdown
                        engineersDropdown.append(new Option(engineer, engineer, true, true));
                    });
                }
                engineersDropdown.trigger('change'); // Update the Select2 dropdown
            },
            error: function (xhr, status, error) {
                console.error('AJAX error:', status, error);
            },
            complete: trackProgress
        }));

        //////////////////////// Get Program /////////////////////////////////////////
        ajaxRequests.push($.ajax({
            url: '/tab-activity/index/GetProgramActReport',
            type: 'GET',
            data: { refNo: referenceNumber },
            success: function (response) {
                console.log('Response from server Program: ', response);

                var programdropdown = $('#program');
                programdropdown.empty(); // Clear existing options

                if (response) {
                    // Parse JSON response
                    var Program = response.split(','); // Assuming product lines are comma-separated

                    Program.forEach(function (program) {
                        // Append each product line as an option to the dropdown
                        programdropdown.append(new Option(program, program, true, true));
                    });
                }

                programdropdown.trigger('change'); // Update the Select2 dropdown
            },

            error: function (xhr, status, error) {
                console.error('AJAX error:', status, error);
            },
            complete: trackProgress
        }));

        /////////////////////////////// Get Copy To Engineer ////////////////////////  
        ajaxRequests.push($.ajax({
            url: '/tab-activity/index/getCopyToEngr',
            type: 'GET',
            data: { refNo: referenceNumber },
            success: function (response) {
                console.log('Response from server Copy To Engineer: ', response);

                var copytoengineer = $('#Copy_to');
                copytoengineer.empty(); // Clear existing options

                // Check if the response is not empty
                if (response) {
                    // Parse JSON response
                    var copy_to_engineers = response.split(','); // Assuming engineers are comma-separated

                    copy_to_engineers.forEach(function (copyToengineer) {
                        // Append each engineer as an option to the dropdown
                        copytoengineer.append(new Option(copyToengineer, copyToengineer, true, true));
                    });
                }
                copytoengineer.trigger('change'); // Update the Select2 dropdown

            },
            error: function (xhr, status, error) {
                console.error('AJAX error:', status, error);
            },
            complete: trackProgress
        }));


        /////////////////////////////// Get Product Line ////////////////////////  
        ajaxRequests.push($.ajax({
            url: '/tab-activity/index/getProdline',
            type: 'GET',
            data: { refNo: referenceNumber },
            success: function (response) {
                console.log('Response from server ProductLine: ', response);

                var productlineDropdown = $('#product_line');
                productlineDropdown.empty(); // Clear existing options

                if (response) {
                    // Parse JSON response
                    var productlines = response.split(','); // Assuming product lines are comma-separated

                    productlines.forEach(function (productline) {
                        // Append each product line as an option to the dropdown
                        productlineDropdown.append(new Option(productline, productline, true, true));
                    });
                }

                productlineDropdown.trigger('change'); // Update the Select2 dropdown
            },
            complete: trackProgress
        }));


        ///////////////////////////////////  Action Plan / Recommendation Modal  //////////////////////////////////////////////////////
        ajaxRequests.push($.ajax({
            url: '/tab-activity/index/getContractDetails_actionplan',  // 
            type: 'GET',
            data: { refNo: referenceNumber },
            success: function (response) {
                console.log('Response from server: ', response);
                // empty the container first
                $("#ActionPlan_Recommendation").empty();

                if (Array.isArray(response)) {
                    // If there is fetched data
                    response.forEach(function (data) {
                        var plantargetdate = data.PlanTargetDate || ''; // Handle null or undefined values
                        var details = data.PlanDetails || ''; // Handle null or undefined values
                        var planowner = data.PlanOwner || ''; // Handle null or undefined values
                        var inputHTML = '<div class="row actionplan">\
           <div class="col-md-2">\
               <div class="participant-container mb-3">\
                   <label for="validationServer12" class="form-label">Plan Target</label>\
                   <div class="input-group">\
                       <input type="text" class="form-control PlanTarget" id="targetPlan" placeholder="mm/dd/yyyy"\
                           value="' + plantargetdate + '">\
                   </div>\
               </div>\
           </div>\
           <div class="col-md-5">\
               <div class="position-container mb-3">\
                   <label for="validationServer12" class="form-label">Details</label>\
                   <div class="input-group">\
                           <textarea type="text" class="form-control Details" id="details" placeholder="Enter Details" rows="3">' + details + '</textarea>\
                   </div>\
               </div>\
           </div>\
           <div class="col-md-3">\
           <div class="position-container mb-3">\
               <label for="validationServer12" class="form-label">Plan Owner</label>\
               <div class="input-group">\
                   <input type="text" class="form-control PlanOwner" placeholder=" Enter Plan Owner"\
                       value="' + planowner + '">\
               </div>\
           </div>\
       </div>\
           <div class="col-md-2 align-self-center">\
               <div class="button-container mb-3">\
                   <button type="button" class="btn btn-primary add-actionplan">Add</button>\
                   <button type="button" class="btn btn-danger delete-actionplan">Delete</button>\
               </div>\
           </div>\
       </div>';

                        // Append it to the container
                        $("#ActionPlan_Recommendation").append(inputHTML);
                    });
                } else {
                    // If there is no fetched data, still display empty fields
                    var inputHTML = '<div class="row actionplan">\
       <div class="col-md-2">\
           <div class="participant-container mb-3">\
               <label for="validationServer12" class="form-label">Plan Target</label>\
               <div class="input-group">\
                   <input type="text" class="form-control PlanTarget" id="targetPlan" placeholder="mm/dd/yyyy"\
                       value="">\
               </div>\
           </div>\
       </div>\
       <div class="col-md-5">\
           <div class="position-container mb-3">\
               <label for="validationServer12" class="form-label">Details</label>\
               <div class="input-group">\
               <textarea type="text" class="form-control Details" id="details" placeholder="Enter Details" rows="3"  value=""></textarea>\
               </div>\
           </div>\
       </div>\
       <div class="col-md-3">\
       <div class="position-container mb-3">\
           <label for="validationServer12" class="form-label">Plan Owner</label>\
           <div class="input-group">\
               <input type="text" class="form-control PlanOwner" placeholder=" Enter Plan Owner"\
                   value="">\
           </div>\
       </div>\
   </div>\
       <div class="col-md-2 align-self-end"> <!-- Adjust this width based on your needs -->\
           <div class="button-container mb-3">\
               <button type="button" class="btn btn-primary add-actionplan">Add</button>\
               <button type="button" class="btn btn-danger delete-actionplan">Delete</button>\
           </div>\
       </div>\
   </div>';
                    // Append empty fields to the container
                    $("#ActionPlan_Recommendation").append(inputHTML);
                }
                //datepicker second option for date
                var today = new Date();
                $('#targetPlan').datepicker({
                format: 'mm/dd/yyyy',
                autoclose: true,
                todayHighlight: true,
                startView: 1,     // Start with year view
                // minViewMode: 2,   // Allow navigating to day view
                startDate: new Date('12/31/2020'),   // Allow navigating to day view
                endDate: today   // Allow navigating to day view
                }).on('changeDate', function (e) {
                    // You can add additional validation or formatting here if needed
                });
                toggleInputsActionPlan(true);
            },
            error: function (xhr, status, error) {
                console.error('AJAX error:', status, error);
            },
            complete: trackProgress
        }));
        ///////////////////////////////////  Participant/Position Modal  //////////////////////////////////////////////////////
        ajaxRequests.push($.ajax({
            url: '/tab-activity/index/getSummaryReport',
            type: 'GET',
            data: { refNo: referenceNumber },
            success: function (response) {
                console.log('Response from server: ', response);

                // empty the container first
                $("#participantAndPositionContainer").empty();

                if (Array.isArray(response)) {
                    // If there is fetched data
                    response.forEach(function (data) {
                        var participant = data.participant || ''; // Handle null or undefined values
                        var position = data.position || ''; // Handle null or undefined values
                        var inputHTML = '<div class="row participantposition">\
                <div class="col-md-5">\
                    <div class="participant-container mb-3">\
                        <label for="validationServer12" class="form-label">Participant:</label>\
                        <div class="input-group">\
                            <input type="text" class="form-control participant" placeholder="Enter Participant"\
                                value="' + participant + '">\
                        </div>\
                    </div>\
                </div>\
                <div class="col-md-5">\
                    <div class="position-container mb-3">\
                        <label for="validationServer12" class="form-label">Position:</label>\
                        <div class="input-group">\
                            <input type="text" class="form-control position" placeholder="Enter Position"\
                                value="' + position + '">\
                        </div>\
                    </div>\
                </div>\
                <div class="col-md-2 align-self-end"> <!-- Adjust this width based on your needs -->\
                    <div class="button-container mb-3">\
                        <button type="button" class="btn btn-primary add-position">Add</button>\
                        <button type="button" class="btn btn-danger delete-position">Delete</button>\
                    </div>\
                </div>\
            </div>';

                        // Append it to the container
                        $("#participantAndPositionContainer").append(inputHTML);
                    });
                } else {
                    // If there is no fetched data, still display empty fields
                    var inputHTML = '<div class="row participantposition">\
                <div class="col-md-5">\
                    <div class="participant-container mb-3">\
                        <label for="validationServer12" class="form-label">Participant:</label>\
                        <div class="input-group">\
                            <input type="text" class="form-control participant" placeholder="Enter Participant"\
                                value="">\
                        </div>\
                    </div>\
                </div>\
                <div class="col-md-5">\
                    <div class="position-container mb-3">\
                        <label for="validationServer12" class="form-label">Position:</label>\
                        <div class="input-group">\
                            <input type="text" class="form-control position" placeholder="Enter Position"\
                                value="">\
                        </div>\
                    </div>\
                </div>\
                <div class="col-md-2 align-self-end"> <!-- Adjust this width based on your needs -->\
                    <div class="button-container mb-3">\
                        <button type="button" class="btn btn-primary add-position">Add</button>\
                        <button type="button" class="btn btn-danger delete-position">Delete</button>\
                    </div>\
                </div>\
            </div>';

                    // Append empty fields to the container
                    $("#participantAndPositionContainer").append(inputHTML);
                }
                toggleInputsParticipant(true);
            },
            error: function (xhr, status, error) {
                console.error('AJAX error:', status, error);
            },
            complete: trackProgress
        }));
        //////////////////////////////////////////////////  Activity Report Get Time Expected //////////////////////////////////////////////////////
        ajaxRequests.push($.ajax({
            url: '/tab-activity/index/getSummaryReport_time',
            type: 'GET',
            data: { refNo: referenceNumber },
            success: function (response) {
                console.log('Response from server: ', response);

                var timeExpectedDropdown = $('#time_expected1');
                timeExpectedDropdown.empty(); // Clear existing options

                // Check if response.time_expected is an array
                if (Array.isArray(response.time_expected)) {
                    response.time_expected.forEach(function (time) {
                        timeExpectedDropdown.append(new Option(time, time, true, true));
                    });
                } else {
                    timeExpectedDropdown.append(new Option(response.time_expected, response.time_expected, true, true));
                }

                timeExpectedDropdown.trigger('change'); // Update the Select2 dropdown
            },
            error: function (xhr, status, error) {
                console.error('AJAX error:', status, error);
            },
            complete: trackProgress
        }));


        $(document).ready(function () {
            let removedFilesHTML = []; // Array to store removed file HTML
            let removeButtonClicked = false; // Variable to track if remove button was clicked
            let originalFilesHTML = []; // Array to store original file HTML before edit
        
            // AJAX request to get the files
            $.ajax({
                url: '/tab-activity/index/getFile',
                type: 'GET',
                data: { refNo: referenceNumber },
                success: function (response) {
                    console.log('Response from server: ', response);

                    if (response.retrieve_files && response.retrieve_files.length > 0) {
                        // Clear the container before appending new files
                        $('#fileDisplay').empty();
                      
                        response.retrieve_files.forEach(function (file) {
                            if (file) {
                                let filePath = 'uploads/' + file; // Adjust the path as needed
                                let fileName = file.split('/').pop(); // Extract filename from filePath
            
                                // Determine MIME type based on filename extension
                                let mimeType = getMimeType(fileName);
            
                                // Define icon path based on MIME type
                                let iconPath = getIconPath(mimeType);
            
                                // Function to set the display for each file
                                function setFileDisplay(fileName, filePath, iconPath) {
                                    // Shorten the filename for display if needed
                                    let displayName = fileName.length > 20 ?
                                        fileName.substring(0, 17) + '...' :
                                        fileName;
            
                                    // Append each file display to the container
                                    $('#fileDisplay').append(`
                                        <div class="file-container" style="margin-left: 2%;"> 
                                            <div style="position: relative; display: inline-block;" >
                                                <img src="${iconPath}" alt="File Icon" style="width:50px;height:50px;">
                                                <button class="btn btn-danger btn-sm remove-button" style="position: absolute; top: -9px; right: 0; width: 20px; height: 20px; border-radius: 50%; padding: 0;"><i class="bi bi-x"></i></button>
                                            </div>
                                            <a href="${filePath}" target="_blank">${displayName}</a>
                                        </div>
                                    `);
                                }
                                originalFilesHTML = $('#fileDisplay').html();
                                setFileDisplay(fileName, filePath, iconPath); // Set the file display for each file
                                $('.remove-button').hide(); // Initially hide remove button
            
                                // Handle edit button click to show respective remove button
                                $('#editbutton').click(function () {
                                      originalFilesHTML = $('#fileDisplay').html();
                                    $('.remove-button').show(); // Show remove button on edit
                                });
            
                                $('#cloneButton').click(function () {
                                   $('#fileDisplay').empty();
                                });
            
                                // Handle remove file button click (using event delegation)
                                $(document).on('click', '.remove-button', function () {
                                    console.log('Remove button clicked');
                                    // Store the removed file container HTML
                                    removedFilesHTML.push($(this).closest('.file-container').prop('outerHTML'));
                                    // Remove the file display container from DOM
                                    $(this).closest('.file-container').remove();
                                    removeButtonClicked = true; // Set removeButtonClicked to true
                                });
            
                                // Handle save button click
                                $('#saveButton').click(function () {
                                    // Assuming ar_id is retrieved from a hidden input or relevant field
                                    var ar_id = $("#ar_id").val();
                                    // Assuming this retrieves the file data
                                    var digiknow_file_data = $('#modal_digiknowFlyersattachment').prop('files')[0];
            
                                    console.log('ar_id:', ar_id);
                                    console.log('digiknow_file:', digiknow_file_data ? digiknow_file_data.name : null);
            
                                    // Conditionally delete the file if remove button was clicked
                                    if (removeButtonClicked) {
                                        // AJAX call to delete the file
                                        if (ar_id) {
                                            $.ajax({
                                                url: '/tab-activity/index/deleteImage',
                                                type: 'POST',
                                                data: {
                                                    ar_id: ar_id,
                                                    digiknow_file: digiknow_file_data ? digiknow_file_data.name : null,
                                                    _token: $('meta[name="csrf-token"]').attr('content') // Include CSRF token
                                                },
                                                success: function (response) {
                                                    console.log('File deleted successfully:', response);
                                                    // Assuming there is an image element to remove
                                                    $('#imageElement').fadeOut('slow', function () {
                                                        $(this).remove();
                                                    });
                                                    // Hide and show appropriate elements after deletion
                                                    $('#fileDisplay').hide();
                                                    $('#modal_digiknowFlyersattachment').show();
                                                    // Hide the delete button after successful deletion
                                                    $('.remove-button').hide(); // Hide remove buttons after deletion
                                                },
                                                error: function (xhr, status, error) {
                                                    console.error('Error deleting file:', error);
                                                }
                                            });
                                        } else {
                                            console.error("Error: ar_id is not available.");
                                        }
                                    }
            
                                    // Reset flag after handling deletion
                                    removeButtonClicked = false;
                                });
                            }
                        });
        
                    } else {
                        // No files found case
                        $('#fileDisplay').html('<p>No files found.</p>');
                    }
                },
                error: function (xhr, status, error) {
                    console.error('AJAX error:', status, error);
                    $('#fileDisplay').html('<p>Error fetching files.</p>');
                },
                complete: trackProgress // Optional function for handling completion
            });
        
            // Handle cancel button click to restore removed files
            $('#cancelButton').click(function () {            
                $('#fileDisplay').empty();

                // Append the original files HTML
               $('#fileDisplay').append(originalFilesHTML);

               // Hide remove buttons after cancel
               $('.remove-button').hide();
            });
        });
        

        $(document).ready(function () {
            let removeButtonClicked = false; // Variable to track if remove button was clicked
            let removedFilesHTML = []; // Array to store removed file HTML
            let originalFilesHTML = []; // Array to store original file HTML before edit
        
            $.ajax({
                url: '/tab-activity/index/getDigiknowFile',
                type: 'GET',
                data: { refNo: referenceNumber },
                success: function (response, status, xhr) {
                    console.log('Response from server: ', response);

                    if (response.retrieve_digiknowfiles && response.retrieve_digiknowfiles.length > 0) {
                        // Clear the container before appending new files
                        $('#digiknowfileDisplay').empty();

                        response.retrieve_digiknowfiles.forEach(function (file) {
                            if (file) {
                                let filePath = 'uploads/' + file; // Assuming file is the file name or path
                                let fileName = file.split('/').pop(); // Extract filename from filePath
            
                                // Determine MIME type based on filename extension (you may need to adjust how you retrieve this)
                                let mimeType = getMimeType(fileName);
            
                                // Define icon path based on MIME type
                                let iconPath = getIconPath(mimeType);
            
                                // Function to set the display for each file
                                function setFileDisplay(fileName, filePath, iconPath) {
                                    // Shorten the filename for display if needed
                                    let displayName = fileName.length > 20 ?
                                        fileName.substring(0, 17) + '...' :
                                        fileName;
            
                                    // Append each file display to the container
                                    $('#digiknowfileDisplay').append(`
                                        <div class="file-container" style="margin-left: 2%;"> 
                                            <div style="position: relative; display: inline-block;" >
                                                <img src="${iconPath}" alt="File Icon" style="width:50px;height:50px;">
                                                <button class="btn btn-danger btn-sm remove-button" style="position: absolute; top: -9px; right: 0; width: 20px; height: 20px; border-radius: 50%; padding: 0;"><i class="bi bi-x"></i></button>
                                            </div>
                                            <a href="${filePath}" target="_blank">${displayName}</a>
                                        </div>
                                    `);
                                }
                                originalFilesHTML = $('#digiknowfileDisplay').html();
                                setFileDisplay(fileName, filePath, iconPath); // Set the file display for each file
            
                                // Hide remove buttons initially
                                $('.remove-button').hide();
    
                                // Handle edit button click to show remove buttons
                                $('#editbutton').click(function () {
                                    originalFilesHTML = $('#digiknowfileDisplay').html();
                                    $('.remove-button').show();
                                });
                                 // Handle edit button click to show remove buttons
                                 $('#cloneButton').click(function () {
                                    $('#digiknowfileDisplay').empty();
                                });
    
                                // Handle remove file button click (using event delegation)
                                $(document).on('click', '.remove-button', function () {
                                    console.log('Remove button clicked');
                                    // Store the removed file container HTML
                                    removedFilesHTML.push($(this).closest('.file-container').prop('outerHTML'));
                                    // Remove the file display container from DOM
                                    $(this).closest('.file-container').remove();
                                    removeButtonClicked = true; // Set removeButtonClicked to true
                                });
            
                                // Handle save button click
                                $('#saveButton').click(function () {
                                    // Assuming ar_id is retrieved from a hidden input or relevant field
                                    var ar_id = $("#ar_id").val();
                                    // Assuming this retrieves the file data
                                    var digiknow_file_data = $('#modal_digiknowFlyersattachment').prop('files')[0];
            
                                    console.log('ar_id:', ar_id);
                                    console.log('digiknow_file:', digiknow_file_data ? digiknow_file_data.name : null);
            
                                    // Conditionally delete the file if remove button was clicked
                                    if (removeButtonClicked) {
                                        // AJAX call to delete the file
                                        if (ar_id) {
                                            $.ajax({
                                                url: '/tab-activity/index/deleteImage',
                                                type: 'POST',
                                                data: {
                                                    ar_id: ar_id,
                                                    digiknow_file: digiknow_file_data ? digiknow_file_data.name : null,
                                                    _token: $('meta[name="csrf-token"]').attr('content') // Include CSRF token
                                                },
                                                success: function (response) {
                                                    console.log('File deleted successfully:', response);
                                                    // Assuming there is an image element to remove
                                                    $('#imageElement').fadeOut('slow', function () {
                                                        $(this).remove();
                                                    });
                                                    // Hide and show appropriate elements after deletion
                                                    $('#digiknowfileDisplay').hide();
                                                    $('#modal_digiknowFlyersattachment').show();
                                                    // Hide the delete button after successful deletion
                                                    $('.remove-button').hide(); // Hide remove buttons after deletion
                                                },
                                                error: function (xhr, status, error) {
                                                    console.error('Error deleting file:', error);
                                                }
                                            });
                                        } else {
                                            console.error("Error: ar_id is not available.");
                                        }
                                    }
            
                                    // Reset flag after handling deletion
                                    removeButtonClicked = false;
                                });
                            }
                        });
        
                    } else {
                        // No files found case
                        $('#digiknowfileDisplay').html('<p>No files found.</p>');
                    }
                },
                error: function (xhr, status, error) {
                    console.error('AJAX error:', status, error);
                    $('#digiknowfileDisplay').html('<p>Error fetching files.</p>');
                },
                complete: trackProgress // Optional function for handling completion
            });
        
             // Handle cancel button click to restore removed files
            $('#cancelButton').click(function () {
                $('#digiknowfileDisplay').empty();

                 // Append the original files HTML
                $('#digiknowfileDisplay').append(originalFilesHTML);

                // Hide remove buttons after cancel
                $('.remove-button').hide();
            });
                
        });
        
        
        
        function getMimeType(fileName) {
            // Implement logic to determine MIME type based on file extension or other criteria
            // Example implementation:
            if (fileName.endsWith('.pdf')) {
                return 'application/pdf';
            } else if (fileName.endsWith('.png')) {
                return 'image/png';
            } else if (fileName.endsWith('.jpg') || fileName.endsWith('.jpeg')) {
                return 'image/jpeg';
            } else if (fileName.endsWith('.xlsx') || fileName.endsWith('.xls')) {
                return 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet';
            } else if (fileName.endsWith('.svg')) {
                return 'image/svg+xml';
            } else if (fileName.endsWith('.doc') || fileName.endsWith('.docx')) {
                return 'application/msword';
            } else if (fileName.endsWith('.txt')) {
                return 'text/plain';
            } else if (fileName.endsWith('.csv')) {
                return 'text/csv';
            } else {
                return 'application/json'; // Default MIME type if none match
            }
        }
        
        function getIconPath(mimeType) {
            // Define icon paths based on MIME type
            const mimeToIcon = {
                'application/pdf': '/assets/img/pdf.png',
                'image/png': '/assets/img/png.png',
                'image/jpeg': '/assets/img/jpg.png',
                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet': '/assets/img/excel.png',
                'image/svg+xml': '/assets/img/svg.png',
                'application/msword': '/assets/img/doc.png',
                'text/plain': '/assets/img/txt.png',
                'text/csv': '/assets/img/csv.png'
                // Add more mappings as needed
            };
        
            // Default icon path
            let iconPath = '/assets/img/download.png';
            if (mimeToIcon[mimeType]) {
                iconPath = mimeToIcon[mimeType];
            }
        
            return iconPath;
        }
        
           

        // // $('#exampleModal').modal('show');
        //    $.when.apply($, ajaxRequests).done(function() {
        //     $("#loading-overlay").hide();
        //     $('#exampleModal').modal('show');


        /////////////////////////Get Others/////////////////////////////////////////////////
        ajaxRequests.push($.ajax({
            url: '/tab-activity/index/getOthers',
            type: 'GET',
            data: { refNo: referenceNumber },
               success: function (response) {
                console.log('Response from server: ', response);
                // Set the Others in the modal
                // Digiknow
                if (response.digiknow_flyers) {
                    let digiknow_file_path = 'uploads/' + response.digiknow_flyers; // Adjust the path as needed
                    console.log(digiknow_file_path);
                    $('#modal_digiknowFlyersattachment').html(`
                                <a href="${digiknow_file_path}" target="_blank">${response.digiknow_flyers}</a>
                            `);
                } else {
                    $('#modal_digiknowFlyersattachment').html('<p>No file found.</p>');
                }
                if (response.receipentBP === '1') {
                    $('#modal_bpDigiCheckbox').prop('checked', true);
                } else {
                    $('#modal_bpDigiCheckbox').prop('checked', false);
                }
                if (response.recipientEU === '1') {
                    $('#modal_euDigiCheckbox').prop('checked', true);
                } else{
                    $('#modal_euDigiCheckbox').prop('checked', false);
                }

                // Internal
                $('#modal_MSIProjName').val(response.msi_proj);
                $('#modal_CompliancePercentage').val(response.percentage);

                // Attendance
                $('#modalperfectAttendance').val(response.perfect_att);

                // Memo
                $('#modal_memoIssued').val(response.memo_issued);
                $('#modal_memoDetails').val(response.memo_details);

                // Feedback
                $('#modal_engrFeedbackInput').val(response.engr_feedback);
                $('#modal_other_rating').val(response.engr_rating);

                //Train To Retain including PKOC /MSCLC , sTracert
                $('#modal_topicName').val(response.topic);
                $('#modal_dateStart').val(response.dateStart);
                $('#modal_dateEnd').val(response.dateEnd);

                // Stracert
                $('#stra_topicName').val(response.topic);
                $('#stra_dateStart').val(response.dateStart);
                $('#stra_dateEnd').val(response.dateEnd);

                ///POC
                $('#modal_prodModel').val(response.product_model);
                $('#modal_assetCode').val(response.asset_code);
                $('#modal_poc_dateStart').val(response.poc_dateStart);
                $('#modal_poc_dateEnd').val(response.poc_dateEnd);
            },
            error: function (xhr, status, error) {
                console.error('AJAX error:', status, error);
            },
            complete: trackProgress
        }));

        ajaxRequests.push($.ajax({
            url: '/tab-activity/index/get_skills_dev',
            type: 'GET',
            data: { refNo: referenceNumber },
               success: function (response) {
                console.log('Response from server1: ', response); 

                // Tech or Prod Skills
                $('#modal_techprodLearned').val(response.prod_learned);

                // Training Name
                $('#modal_trainingName').val(response.training_name);
                $('#modal_location').val(response.training_location);
                $('#modal_speaker').val(response.training_speaker);
                if (response.bp_attendees === '1') {
                    $('#bpCheckbox').prop('checked', true);
                } else {
                    $('#bpCheckbox').prop('checked', false);
                }
                if (response.eu_attendees === '1') {
                    $('#euCheckbox').prop('checked', true);
                } else{
                    $('#euCheckbox').prop('checked', false);
                }
                if (response.msi_attendees === '1') {
                    $('#MSICheckbox').prop('checked', true);
                } else{
                    $('#MSICheckbox').prop('checked', false);
                }

                // Exam Status
                $('#modal_title').val(response.exam_title);
                $('#modal_examCode').val(response.exam_name);
                $('#modal_takeStatusDropdown').val(response.take_status);
                $('#modal_scoreDropdown').val(response.exam_score);
                $('#modal_examTypeDropdown').val(response.exam_type);
                $('#modal_incentiveStatusDropdown').val(response.exam_incStatus);
                $('#modal_incentiveDetailsDropdown').val(response.exam_incdetails);
                $('#modal_amount').val(response.exam_incAmount);

            },
            error: function (xhr, status, error) {
                console.error('AJAX error:', status, error);
            },
            complete: trackProgress
        }));

    });
});



////////////////////////// Clone Participants and Position //////////////////////////////////

$(document).ready(function () {
    // Function to add a new set of fields

    $(document).on("click", ".add-position", function () {
        var clonedHTML = $(this).closest(".row").clone(); // Clone the HTML structure
        clonedHTML.find(".participant").val(""); // Clear participant input value
        clonedHTML.find(".position").val(""); // Clear position input value
        $("#participantAndPositionContainer").append(clonedHTML); // Append the cloned HTML to the container
    });

    // Function to delete a set of fields
    $(document).on("click", ".delete-position", function () {
        var row = $(this).closest(".row");
        // Check if the row being deleted is the first row
        if (row.index() === 0) {
            // Clear input values instead of deleting the row
            row.find(".participant").val("");
            row.find(".position").val("");
        } else {
            // Delete the row if it's not the first row
            row.remove();
        }
    });
});

////////////////////////// Clone Action Plan / Recommendation //////////////////////////////////

$(document).ready(function () {
    // Function to add a new set of fields
    $(document).on("click", ".add-actionplan", function () {
        var clonedHTML = $(this).closest(".row").clone(); // Clone the HTML structure
        clonedHTML.find(".PlanTarget").val(""); // Clear Plan Target input value
        clonedHTML.find(".Details").val(""); // Clear Details input value
        clonedHTML.find(".PlanOwner").val(""); // Clear Plan Owner input value
        $("#ActionPlan_Recommendation").append(clonedHTML); // Append the cloned HTML to the container
    });

    // Function to delete a set of fields
    $(document).on("click", ".delete-actionplan", function () {
        var row = $(this).closest(".row");
        // Check if the row being deleted is the first row
        if (row.index() === 0) {
            // Clear input values instead of deleting the row
            row.find(".PlanTarget").val(""); // Clear Plan Target input value
            row.find(".Details").val(""); // Clear Details input value
            row.find(".PlanOwner").val(""); // Clear Plan Owner input value
        } else {
            // Delete the row if it's not the first row
            row.remove();
        }
    });

});


////////////////////////// Show/Hide Forms //////////////////////////////////

document.addEventListener('DOMContentLoaded', function () {
    // Define a function to check conditions and toggle visibility of cards
    function checkConditionsAndToggleVisibility() {

        const category = document.querySelector('#reportDropdown1').value;
        const status = document.querySelector('#statusDropdown1').value;
        const attachmentSection = document.getElementById('Attachment');
        // Hide all cards first
        document.querySelectorAll('.modal-body .card').forEach(card => card.style.display = 'none');
        attachmentSection.style.display = 'none';

        $('#time_expected1').prop('disabled', false);
        $('#time_reported1').prop('disabled', false);
        $('#time_exited1').prop('disabled', false);

        // Show the required cards if conditions are met
        ///////////////////////////// Support Request //////////////////////////
        if (category === 'Support Request' && status === 'Pending') {
            document.getElementById('activity_details').style.display = '';
            document.getElementById('Contract_Details').style.display = '';
        }
        if (category === 'Support Request' && (status === 'Cancelled' || status === 'Activity Report being created' || status === 'Completed')) {
            document.getElementById('activity_details').style.display = '';
            document.getElementById('Contract_Details').style.display = '';
            document.getElementById('Act_summary_report').style.display = '';
            document.getElementById('Participant_Position').style.display = '';
            document.getElementById('customer_requirements').style.display = '';
            document.getElementById('Activity_Done').style.display = '';
            document.getElementById('Agreements').style.display = '';
            document.getElementById('action_plan_recommendation').style.display = '';
            attachmentSection.style.display = '';
        }

        ///////////////////////////// iSupport Services || Client Calls || Partner Enablement/Recruitment || Supporting Activity //////////////////////////

        if ((category === 'iSupport Services' || category === 'Client Calls' || category === 'Partner Enablement/Recruitment' || category === 'Supporting Activity') && status === 'Pending') {
            document.getElementById('quick_addActivity1').style.display = '';
            document.getElementById('Contract_Details').style.display = '';
            document.getElementById('Act_summary_report').style.display = '';

        }
        if ((category === 'iSupport Services' || category === 'Client Calls' || category === 'Partner Enablement/Recruitment' || category === 'Supporting Activity') && (status === 'Cancelled' || status === 'Activity Report being created' || status === 'Completed')) {
            document.getElementById('quick_addActivity1').style.display = '';
            document.getElementById('Contract_Details').style.display = '';
            document.getElementById('Act_summary_report').style.display = '';
            document.getElementById('Participant_Position').style.display = '';
            document.getElementById('customer_requirements').style.display = '';
            document.getElementById('Activity_Done').style.display = '';
            document.getElementById('Agreements').style.display = '';
            document.getElementById('action_plan_recommendation').style.display = '';
            attachmentSection.style.display = '';
        }

        ///////////////////////////// Internal Enablement //////////////////////////

        if (category === 'Internal Enablement' && status === 'Pending') {
            document.getElementById('quick_addActivity1').style.display = '';
            document.getElementById('Act_summary_report').style.display = '';
        }

        if (category === 'Internal Enablement' && (status === 'Cancelled' || status === 'Activity Report being created' || status === 'Completed')) {
            document.getElementById('quick_addActivity1').style.display = '';
            document.getElementById('Act_summary_report').style.display = '';
            document.getElementById('Participant_Position').style.display = '';
            document.getElementById('customer_requirements').style.display = '';
            document.getElementById('Activity_Done').style.display = '';
            document.getElementById('Agreements').style.display = '';
            document.getElementById('action_plan_recommendation').style.display = '';
            attachmentSection.style.display = '';

        }

        ///////////////////////////// Skills Development //////////////////////////
        if ((category === 'Skills Development' || category === 'Others') && (status === 'Pending' || status === 'Cancelled' || status === 'Activity Report being created' || status === 'Completed')) {
            document.getElementById('quick_addActivity1').style.display = '';
            document.getElementById('Act_summary_report').style.display = '';
            attachmentSection.style.display = '';

            $('#editbutton, #cloneButton').click(function () {
                //Enable the report name and report status dropdown
                      $('#time_expected1').prop('disabled', true);
                      $('#time_reported1').prop('disabled', true);
                      $('#time_exited1').prop('disabled', true);
               });
               $('#time_expected1').prop('disabled', true);
               $('#time_reported1').prop('disabled', true);
               $('#time_exited1').prop('disabled', true);
        }
        else{
            $('#editbutton, #cloneButton').click(function () {
                //Enable the report name and report status dropdown
                      $('#time_expected1').prop('disabled', false);
                      $('#time_reported1').prop('disabled', false);
                      $('#time_exited1').prop('disabled', false);
               });
               $('#time_expected1').prop('disabled', false);
               $('#time_reported1').prop('disabled', false);
               $('#time_exited1').prop('disabled', false);
        }
    }
    // Function to handle change event on dropdowns
    function handleDropdownChange() {
        checkConditionsAndToggleVisibility();
    }

    // Attach a handler to the modal's show event to check the conditions
    $('#exampleModal').on('show.bs.modal', function () {
        checkConditionsAndToggleVisibility();
    });
    // Add event listeners for dropdown change events
    document.querySelector('#reportDropdown1').addEventListener('change', handleDropdownChange);
    document.querySelector('#statusDropdown1').addEventListener('change', handleDropdownChange);
});

// ////////////////// Dynamic Activity Type Dropdown /////////////////////////

$(document).ready(function () {
    $('#exampleModal').on('shown.bs.modal', function () {
        const category = $('#report_category .report').text().replace(/\//g, '_');
        $('#Activity_Type').select2({
            width: '100%',
            dropdownParent: $('#exampleModal .modal-content'),
            ajax: {
                url: `/getActivityTypes/${encodeURIComponent(category)}`,
                dataType: 'json',
                processResults: function (data) {
                    return {
                        results: $.map(data, function (activityType) {
                            return {
                                id: activityType,
                                text: activityType
                            };
                        })
                    };
                }
            }
        });
        // Add the onchange event listener
        // $('#Activity_Type').on('change', function () {
        //     var selectedValue = $(this).val();
        //     console.log('Report:', category);
        //     console.log('Activity Type:', selectedValue);
        // });
    });
});


////////// Dynamic Productline Dropdown /////////////////////////

$(document).ready(function () {
    $('#exampleModal').on('shown.bs.modal', function () {


        $('#product_line').select2({
            width: '100%',
            dropdownParent: $('#exampleModal .modal-content'),
            multiple: true,
            ajax: {
                url: '/tab-experience-center/productLine/getProductline',
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    return {
                        term: params.term // Term entered by the user
                    };
                },
                processResults: function (response) {
                    // Check if response is an array
                    if (Array.isArray(response.data)) {
                        // Map the array data to Select2 format
                        return {
                            results: response.data.map(function (getProductline) {
                                return {
                                    id: getProductline.description, // Assuming 'flex_value_id' is the id
                                    text: getProductline.description,
                                    code: getProductline.flex_value // Store the product code in a 'code' attribute
                                };
                            })
                        };
                    } else {
                        console.error('Response data is not an array:', response.data);
                        return { results: [] };
                    }
                },
                error: function (xhr, status, error) {
                    console.error('Error fetching product lines:', error);
                }
            }
        });
        // Event listener for changes in the selected product lines
        $('#product_line').on('select2:select', function (e) {
            updateProductCode();
            updateProductLine();
        });

        $('#product_line').on('select2:unselect', function (e) {
            updateProductCode(); // Update product code when a product line is removed
        });

        $('#product_line').on('change', function () {
            updateProductLine();
        });
    });

    // Automatic productCode application
    function updateProductCode() {
        var selectedProductLines = $('#product_line').select2('data');
        var productCodes = selectedProductLines.map(function (productLine) {
            return productLine.text;
        }).join(', ');

        $('#prod_code').val(productCodes);
    }

    // For passing data of productline and productCode
    function updateProductLine() {
        var selectedProductLines = $('#product_line').select2('data');
        var productLineDescriptions = selectedProductLines.map(function (productLine) {
            return productLine.text;
        }).join(', ');
        $('#product_line_input').val(productLineDescriptions);
    }
});

///////////////////////////////////////////////////////// Dynamic Activity Type / Program  Dropdown and Show Hide Form ///////////////////////////

$(document).ready(function () {
    $('#exampleModal').on('shown.bs.modal', function () {
        // Function to handle form display based on selected values
        function handleFormDisplay(category, selectedValue, source) {
            // Hide all form elements initially
         

            if (source === 'activity_type') {
                   $('#othersDigiKnow, #otherInternalProject, #otherAttendance, #otherMemo, #otherFeedback, #otherTrainToRetain, #skillsTech, #TechAndSkillsDevt, #POC').hide();
                if (category === 'Client Calls' && selectedValue === 'POC (Proof of Concept)') {
                    document.getElementById('POC').style.display = '';
                }
    
                if (category === 'Skills Development' && (selectedValue === 'Technical Certification' || selectedValue === 'Sales Certification')) {
                    document.getElementById('skillsTech').style.display = '';
                }
    
                if (category === 'Skills Development' && selectedValue === 'Technology or Product Skills Devt') {
                    document.getElementById('TechAndSkillsDevt').style.display = '';
                }
    
                if (category === 'Skills Development' && (selectedValue === 'Vendor Training' || selectedValue === 'Bootcamp Attended' || selectedValue === 'TCT (Technology Cross Training)-Attended')) {
                    document.getElementById('SkillsDevOthers').style.display = '';
                }
    
                if (category === 'Others' && selectedValue === 'DIGIKnow') {
                    document.getElementById('othersDigiKnow').style.display = '';
                }
                if (category === 'Others' && selectedValue === 'Internal Project') {
                    document.getElementById('otherInternalProject').style.display = '';
                }
                if (category === 'Others' && selectedValue === 'Perfect Attendance under Merit') {
                    document.getElementById('otherAttendance').style.display = '';
                }
                if (category === 'Others' && selectedValue === 'Memo from HR under Demerit') {
                    document.getElementById('otherMemo').style.display = '';
                }
                if (category === 'Others' && selectedValue === 'Feedback On Engineer') {
                    document.getElementById('otherFeedback').style.display = '';
                }
                if (category === 'Others' && selectedValue === 'Train To Retain (T2R)') {
                    document.getElementById('otherTrainToRetain').style.display = '';
                }
            }

            if (source === 'program') {
                if (category === 'Partner Enablement_Recruitment' && selectedValue === 'sTraCert') {
                    document.getElementById('sTracert').style.display = '';
                } else if (category === 'Internal Enablement' && selectedValue === 'PKOC / MSLC') {
                    document.getElementById('sTracert').style.display = '';
                } else {
                    $('#sTracert').hide();
                }
            }
    }

        // Add the onchange event listener for #Activity_Type
        $('#Activity_Type').on('change', function () {
            var category = document.querySelector('#reportDropdown1').value.replace(/\//g, '_');
            var selectedValue = $(this).val();
            handleFormDisplay(category, selectedValue, 'activity_type');
        });

        // Add the onchange event listener for #program
        $('#program').on('change', function () {
            var category = document.querySelector('#reportDropdown1').value.replace(/\//g, '_');
            var selectedValue = $(this).val();
            handleFormDisplay(category, selectedValue, 'program');
        });

        // Set up event listener for reportDropdown1 change
        $('#reportDropdown1').on('change', function () {
            const category = document.querySelector('#reportDropdown1').value.replace(/\//g, '_');

            // Clear the #Activity_Type and #program dropdowns
            $('#Activity_Type').val(null).empty();
            $('#program').val(null).empty();

            // Initialize select2 for #Activity_Type
            $('#Activity_Type').select2({
                width: '100%',
                dropdownParent: $('#exampleModal .modal-content'),
                ajax: {
                    url: `/getActivityTypes/${encodeURIComponent(category)}`,
                    dataType: 'json',
                    processResults: function (data) {
                        return {
                            results: $.map(data, function (activityType) {
                                return {
                                    id: activityType,
                                    text: activityType
                                };
                            })
                        };
                    }
                }
            });

            // Initialize select2 for #program
            $('#program').select2({
                width: '100%',
                dropdownParent: $('#exampleModal .modal-content'),
                ajax: {
                    url: `/getProgram/${encodeURIComponent(category)}`,
                    dataType: 'json',
                    processResults: function (data) {
                        return {
                            results: $.map(data, function (program) {
                                return {
                                    id: program,
                                    text: program
                                };
                            })
                        };
                    }
                },
                success: function (data) {
                    console.log("Success:", data); // Log successful response
                },
                error: function (xhr, status, error) {
                    console.error("Error:", status, error); // Log AJAX error
                }
            });
        });

        var existingCategory = $('#reportDropdown1').val().replace(/\//g, '_');
        var existingActivityType = $('#Activity_Type').val();
        var existingProgram = $('#program').val();

        if (existingCategory) {
            var hasHandled = false;

            if (existingActivityType) {
                var matchActivityTypeCondition = false;
                // Check if Activity_Type matches the condition
                if (existingCategory === 'Client Calls' && existingActivityType === 'POC (Proof of Concept)') {
                    matchActivityTypeCondition = true;
                }
                if (existingCategory === 'Skills Development' && 
                    (existingActivityType === 'Technical Certification' || 
                     existingActivityType === 'Sales Certification' ||
                     existingActivityType === 'Technology or Product Skills Devt' ||
                     existingActivityType === 'Vendor Training' ||
                     existingActivityType === 'Bootcamp Attended' ||
                     existingActivityType === 'TCT (Technology Cross Training)-Attended')) {
                    matchActivityTypeCondition = true;
                }
                if (existingCategory === 'Others' && 
                    (existingActivityType === 'DIGIKnow' || 
                     existingActivityType === 'Internal Project' ||
                     existingActivityType === 'Perfect Attendance under Merit' ||
                     existingActivityType === 'Memo from HR under Demerit' ||
                     existingActivityType === 'Feedback On Engineer' ||
                     existingActivityType === 'Train To Retain (T2R)')) {
                    matchActivityTypeCondition = true;
                }

                if (matchActivityTypeCondition) {
                    handleFormDisplay(existingCategory, existingActivityType, 'activity_type');
                    hasHandled = true;
                }
            }

            if (!hasHandled && existingProgram) {
                var matchProgramCondition = false;
                // Check if Program matches the condition
                if (existingCategory === 'Partner Enablement_Recruitment' && existingProgram === 'sTraCert') {
                    matchProgramCondition = true;
                }
                if (existingCategory === 'Internal Enablement' && existingProgram === 'PKOC / MSLC') {
                    matchProgramCondition = true;
                }

                if (matchProgramCondition) {
                    handleFormDisplay(existingCategory, existingProgram, 'program');
                    hasHandled = true;
                }
            }
        }
    });
});

//////////////////// Dynamic Program Dropdown /////////////////////////
$(document).ready(function () {
    $('#exampleModal').on('shown.bs.modal', function () {
        const category = document.querySelector('#reportDropdown1').value.replace(/\//g, '_');

        // console.log(category);
        // Ensure category is not empty
        $('#program').select2({
            width: '100%',
            dropdownParent: $('#exampleModal .modal-content'),
            ajax: {
                url: `/getProgram/${encodeURIComponent(category)}`,
                dataType: 'json',
                processResults: function (data) {
                    return {
                        results: $.map(data, function (program) {
                            return {
                                id: program,
                                text: program
                            };
                        })
                    };
                }
            },
            success: function (data) {
                console.log("Success:", data); // Log successful response
            },
            error: function (xhr, status, error) {
                console.error("Error:", status, error); // Log AJAX error
            }
        });

    });
});

