var originalReferenceNumber;

// var table = $('#exampleModal').DataTable({});

// Store the original reference number when the modal is opened
$('#exampleModal').on('show.bs.modal', function () {
    originalReferenceNumber = $('#reference_no .reference_no').text();
    originalReferenceNumber = $('#Ref_No').val();
});

$('#exampleModal').on('hidden.bs.modal', function () {
    $('#reference_no .reference_no').text(originalReferenceNumber);
    $('#Ref_No').val(originalReferenceNumber);
});

$('#exampleModal').on('hidden.bs.modal', function () {
    $('#projtype_button1').prop('disabled', true);
    $('#myDropdown1').prop('disabled', true);
});

//////////////////////////////////////// Disable Project Name and Project Type ///////////////////////////
document.getElementById('reportDropdown1').addEventListener('change', function () {
    var reportValue = this.value;
    var projTypeDropdown = document.getElementById('projtype_button1');
    var projectNameDropdown = document.getElementById('myDropdown1');


    // Check if the selected report is 'iSupport Services'
    if (reportValue === 'iSupport Services' || reportValue === '2') {
        // Enable the other two buttons
        projTypeDropdown.disabled = false;
        projectNameDropdown.disabled = false;

    } else {
        // Disable the other two buttons
        projTypeDropdown.disabled = true;
        projectNameDropdown.disabled = true;
        $("#projtype_button1").val("");
        $('#myDropdown1').empty();
    }
});

$(document).ready(function () {
    $('#exampleModal').on('shown.bs.modal', function () {
        $('#myDropdown1').select2({
            width: '100%',
            dropdownParent: $('#exampleModal .modal-content'),
        });
    });

    $('#projtype_button1').change(function () {
        var projectType = $(this).val();
        var projecttypenumber = 0;

        if (projectType === "Implementation") {
            projecttypenumber = 1;
        } else if (projectType === "Maintenance Agreement") {
            projecttypenumber = 2;
        }

        if (projecttypenumber !== '') {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.ajax({
                url: '/tab-activity/create-activity/getProjectName',
                type: 'GET',
                data: {
                    projecttypenumber: projecttypenumber
                },
                success: function (response) {
                    // Clear existing options
                    $('#myDropdown1').empty();
                    // Append new options
                    $.each(response, function (index, value) {
                        $('#myDropdown1').append('<option value="' + value.id + '">' + value.proj_name + '</option>');
                    });
                    // Enable the dropdown
                    $('#myDropdown1').prop('disabled', false);
                },
                error: function (xhr) {
                    console.log(xhr.responseText);
                }
            });

        } else {
            // If no project type selected, disable and empty the second dropdown
            $('#myDropdown1').prop('disabled', true).empty();
        }
    });
});

////////////////////////// Select2 Engineer //////////////////////////////////

$(document).ready(function () {
    $('#exampleModal').on('shown.bs.modal', function () {
        $('#engineers_modal, #engineers_modal_two, #Copy_to').select2({
            width: '60%',
            dropdownParent: $('#exampleModal .modal-content'),
            multiple: true,
            ajax: {
                url: '/ldap',
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    return {
                        search: params.term // send the typed search term to the server
                    };
                },
                processResults: function (data) {
                    // processing data
                    return {
                        results: $.map(data, function (item) {
                            return {
                                id: item.engineer,
                                text: item.engineer
                            };
                        }).sort(function (a, b) {
                            return a.text.localeCompare(b.text);
                        })
                    };
                }
            }
        });
    });
});


////////////////////////// Select2 Time Reported //////////////////////////////////

$(document).ready(function () {
    $('#exampleModal').on('shown.bs.modal', function () {
        // Initialize Select2 for the time_reported dropdown
        $('#time_reported1').select2({
            width: '60%',
            dropdownParent: $('#exampleModal .modal-content'),
            ajax: {
                url: '/tab-activity/create-activity/getTime_update',
                dataType: 'json',
                data: function (params) {
                    return {
                        term: params.term, // Pass the search term to the server
                    };
                },
                processResults: function (response) {
                    // Check if response is an array
                    if (Array.isArray(response.data)) {
                        // Map the array data to Select2 format
                        return {
                            results: response.data.map(function (getTime) {
                                return {
                                    id: getTime,
                                    text: getTime
                                };
                            })
                        };
                    }
                }
            }
        })
    });
});



////////////////////////// Select2 Time Expected //////////////////////////////////


$(document).ready(function () {
    $('#exampleModal').on('shown.bs.modal', function () {
        // Initialize Select2 for the time_reported dropdown
        $('#time_expected1').select2({
            width: '60%',
            dropdownParent: $('#exampleModal .modal-content'),
            ajax: {
                url: '/tab-activity/create-activity/getTime_update',
                dataType: 'json',
                data: function (params) {
                    return {
                        term: params.term, // Pass the search term to the server
                    };
                },
                processResults: function (response) {
                    // Check if response is an array
                    if (Array.isArray(response.data)) {
                        // Map the array data to Select2 format
                        return {
                            results: response.data.map(function (getTime) {
                                return {
                                    id: getTime,
                                    text: getTime
                                };
                            })
                        };
                    }
                }
            }
        })
    });
});


////////////////////////// Select2 Time Exited //////////////////////////////////

$(document).ready(function () {
    $('#exampleModal').on('shown.bs.modal', function () {
        // Initialize Select2 for the time_reported dropdown
        $('#time_exited1').select2({
            width: '60%',
            dropdownParent: $('#exampleModal .modal-content'),
            ajax: {
                url: '/tab-activity/create-activity/getTime_update',
                dataType: 'json',
                data: function (params) {
                    return {
                        term: params.term, // Pass the search term to the server
                    };
                },
                processResults: function (response) {
                    // Check if response is an array
                    if (Array.isArray(response.data)) {
                        // Map the array data to Select2 format
                        return {
                            results: response.data.map(function (getTime) {
                                return {
                                    id: getTime,
                                    text: getTime
                                };
                            })
                        };
                    }
                }
            }
        })
    });
});


///////////////////////////// Disable Formfields in Display ///////////////////////////
$(document).ready(function () {
    // Function to toggle the disabled attribute of input fields
    function toggleInputs(disabled) {
        $('.modal-body input, .modal-body textarea, .modal-body select').prop('disabled', disabled);
    }

    // Function to toggle visibility of buttons
    function toggleButtons(editMode) {
        if (editMode) {
            // Show save and cancel buttons
            $('#saveButton, #cancelButton').show();
            // Hide forward and clone buttons
            $('#forwardButton, #cloneButton, #editbutton, #saveCloneButton').hide();
        } else {
            // Show forward and clone buttons
            $('#forwardButton, #cloneButton, #editbutton').show();
            // Hide save and cancel buttons
            $('#saveButton, #cancelButton, #saveCloneButton').hide();
        }
    }

    function cloneButton(cloneMode) {
        if (cloneMode) {
            $('#forwardButton, #cloneButton, #editbutton, #saveButton ').hide();
            // Show save Clone Button
            $('#saveCloneButton, #cancelButton').show();
        }
    }


    // Show modal event
    $('#exampleModal').on('shown.bs.modal', function () {
        // Disable input fields initially
        toggleInputs(true);
        // Show forward and clone buttons
        toggleButtons(false);
    });

    // Edit button click event
    $('#editbutton').click(function () {

        // Toggle the disabled attribute of input fields
        toggleInputs(false); // Enable inputs
        toggleButtons(true); // Show save and cancel buttons

        //Enable the report name and report status dropdown
        $('#reportDropdown1').prop('disabled', false);
        $('#statusDropdown1').prop('disabled', false);

    });


    // Edit button click event
    $('#cloneButton').click(function () {
        // Toggle the disabled attribute of input fields
        toggleInputs(false); // Enable inputs
        cloneButton(true); // Show clone, save and cancel buttons


        //Enable the report name and report status dropdown
        $('#reportDropdown1').prop('disabled', false);
        $('#statusDropdown1').prop('disabled', false);

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        // Send AJAX request to the controller
        $.ajax({
            url: '/tab-activity/index/getcloneReference',  // update this URL as per your route
            type: 'GET',
            success: function (response) {
                console.log('Response from server:', response);
                $('#reference_no .reference_no').text(response);
                $('#Ref_No').val(response);

            },
            error: function (xhr, status, error) {

                console.error('AJAX error:', status, error);
            }
        });

    });

    // // Save button click event
    // $('#saveButton').click(function () {
    //     toggleInputs(true); // Disable inputs
    //     toggleButtons(false); // Show forward and clone buttons
    // });

    // Cancel button click event
    $('#cancelButton').click(function () {

        toggleInputs(true); // Disable inputs
        toggleButtons(false); // Show forward and clone buttons

        //Enable the report name and report status dropdown
        $('#reportDropdown1').prop('disabled', true);
        $('#statusDropdown1').prop('disabled', true);
        $('#projtype_button1').prop('disabled', true);
        $('#myDropdown1').prop('disabled', true);

        $("#projtype_button1").val("");
        $('#myDropdown1').empty();

        // Revert back to the original reference number
        $('#reference_no .reference_no').text(originalReferenceNumber);
        $('#Ref_No').val(originalReferenceNumber);
    });
});

$(document).ready(function () {

    $("#saveButton").off("click").on("click", function () {


        if (validateFormData()) {

            $("#loading-overlay").show();

            /// Report Details 
            ///////////////////// 1st phase  Header //////////////////////////
            var report = $('#reportDropdown1').val();
            var status = $('#statusDropdown1').val();
            var projtype = $('#projtype_button1').val();
            var projname = $('#myDropdown1  option:selected').text().trim();
            var reference_num = $('#reference_no .reference_no').text();

            ///////////////////// 2nd phase Activity Details //////////////////////////
            var act_details = $('#Activity_details').val();
            var act_details_req = $('#act_details_requester').val();
            var product_engr = $('#engineers_modal option:selected')
                .map(function () {
                    return $(this).text().trim();
                })
                .get()
                .join(', ');
            console.log("Product Engineer:", product_engr)
            var date_filed = $('#Date_Filed').val();
            var act_details_activity = $('#act_details_activity').val();
            // var copy_to = $('#Copy_to').val();

            var copy_to = $('#Copy_to option:selected')
                .map(function () {
                    return $(this).text().trim();
                })
                .get()
                .join(', ');
            console.log("Copy To:", copy_to)

            var date_needed = $('#Date_Needed').val();
            var special_instr = $('#special_instruction').val();

            ///////////////////// 3rd phase Contract Details//////////////////////////

            var reseller = $('#Reseller').val();
            var reseller_contact = $('#reseller_contact_info').val();
            var reseller_phone_email = $('#reseller_phone_email').val();
            var enduser_name = $('#end_user_name').val();
            var enduser_contact = $('#end_user_contact').val();
            var enduser_email = $('#end_user_email').val();
            var enduser_location = $('#end_user_loc').val();

            ///////////////////// 4th phase Activity Summary Report //////////////////////////

            var Act_date = $('#act_date').val();
            var Activity_type = $('#Activity_Type').val();
            var Program = $('#program').val();

            // Assuming Product_line is an array
            var Product_line = $('#product_line').val();

            // Trim each element in the array
            for (var i = 0; i < Product_line.length; i++) {
                Product_line[i] = Product_line[i].trim();
            }

            var Time_expected1 = $('#time_expected1').val();
            var Time_reported1 = $('#time_reported1').val();
            var Time_exited1 = $('#time_exited1').val();

            var engineer_name = $('#engineers_modal_two').val();

            var Venue = $('#venue').val();
            var Send_copy_to = $('#sendcopyto').val();

            var formData = [];
            $(".participantposition").each(function () {
                var participant = $(this).find(".participant").val();
                var position = $(this).find(".position").val();
                if (participant !== undefined && position !== undefined && participant !== "" && position !== "") {
                    formData.push({ participant: participant, position: position });
                }
            });

            ///////////////////// 5th phase Activity Summary Report //////////////////////////

            var customer_req = $('#customerReqfield').val();
            var Activity_Done = $('#activity_donefield').val();
            var Agreements = $('#Agreementsfield').val();

            ///////////////////// 6th phase Activity Summary Report //////////////////////////

            var ActionPlanRecommendation = [];
            $(".actionplan").each(function () {
                var plantarget = $(this).find(".PlanTarget").val();
                var details = $(this).find(".Details").val();
                var planowner = $(this).find(".PlanOwner").val();
                if (plantarget !== undefined && details !== undefined && planowner !== undefined
                    && plantarget !== "" && details !== "" && planowner !== "") {
                    ActionPlanRecommendation.push({ plantarget: plantarget, details: details, planowner: planowner });
                }
            });

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            // Make the first AJAX request
            $.ajax({
                type: 'POST',
                url: '/tab-activity/index/editModal',
                data: {
                    report: report,
                    status: status,
                    projname: projname,
                    projtype: projtype,
                    reference_num: reference_num,

                    act_details: act_details,
                    act_details_req: act_details_req,
                    product_engr: product_engr,
                    copy_to: copy_to,
                    date_filed: date_filed,
                    act_details_activity: act_details_activity,
                    date_needed: date_needed,
                    special_instr: special_instr,

                    reseller: reseller,
                    reseller_contact: reseller_contact,
                    reseller_phone_email: reseller_phone_email,
                    enduser_name: enduser_name,
                    enduser_contact: enduser_contact,
                    enduser_email: enduser_email,
                    enduser_location: enduser_location,

                    Act_date: Act_date,
                    Activity_type: Activity_type,
                    Program: Program,
                    Product_line: Product_line,
                    Time_expected1: Time_expected1,
                    Time_reported1: Time_reported1,
                    Time_exited1: Time_exited1,
                    engineer_name: engineer_name,
                    Venue: Venue,
                    Send_copy_to: Send_copy_to,

                    formData: formData,

                    customer_req: customer_req,
                    Activity_Done: Activity_Done,
                    Agreements: Agreements,

                    ActionPlanRecommendation: ActionPlanRecommendation,

                },
                success: function (response) {
                    console.log('Response from server:', response);
                    if (response.ar_id) {
                        console.log('Generated ar_id:', response.ar_id);

                        // Check if a file has been uploaded
                        var file_data = $('#upload_file').prop('files')[0];
                        if (file_data) {
                            var form_data = new FormData();
                            form_data.append('file', file_data);
                            form_data.append('ar_id', response.ar_id); // Append ar_id to FormData

                            // Log FormData entries
                            form_data.forEach(function (value, key) {
                                console.log(key, value);
                            });

                            // Log the file_data directly
                            console.log("File Data:", form_data.get('file'));

                            // Make the second AJAX request
                            $.ajax({
                                url: '/tab-activity/index/editImage',
                                dataType: 'text',
                                cache: false,
                                contentType: false,
                                processData: false,
                                data: form_data,
                                type: 'post',
                                success: function (output) {
                                    console.log('Response from server:', output);
                                    // Hide loading overlay and enable screen
                                    $("#loading-overlay").hide();
                                    alert("Data saved successfully!");
                                    // Close the modal
                                    $('#exampleModal').modal('hide');
                                    // Refresh the page
                                    location.reload();


                                },
                                error: function (xhr, status, error) {
                                    console.error('Error:', error);
                                    // Hide loading overlay and enable screen
                                    $("#loading-overlay").hide();
                                    alert("Error1 saving file.");


                                }
                            });
                        } else {
                            console.log('No file uploaded.');
                            // Hide loading overlay and enable screen
                            $("#loading-overlay").hide();
                            alert("Data saved successfully!");
                            $('#exampleModal').modal('hide');
                            location.reload();


                        }
                    } else {
                        // Hide loading overlay and enable screen
                        $("#loading-overlay").hide();
                        alert("Data saved successfully!");

                    }
                },
                error: function (xhr, status, error) {
                    console.error('Error:', error);
                    // Hide loading overlay and enable screen
                    $("#loading-overlay").hide();
                    alert("Error3 saving data.");

                }
            });
        }
    });
});



$(document).ready(function () {

    $("#saveCloneButton").off("click").on("click", function () {

        $("#loading-overlay").show();

        /// Report Details 
        ///////////////////// 1st phase  Header //////////////////////////
        var report = $('#reportDropdown1').val();
        var status = $('#statusDropdown1').val();
        var projtype = $('#projtype_button1').val();
        var projname = $('#myDropdown1  option:selected').text().trim();
        var reference_num = $('#reference_no .reference_no').text();

        ///////////////////// 2nd phase Activity Details //////////////////////////
        var act_details = $('#Activity_details').val();
        var act_details_req = $('#act_details_requester').val();
        var product_engr = $('#engineers_modal option:selected')
            .map(function () {
                return $(this).text().trim();
            })
            .get()
            .join(', ');
        console.log("Product Engineer:", product_engr)
        var date_filed = $('#Date_Filed').val();
        var act_details_activity = $('#act_details_activity').val();
        // var copy_to = $('#Copy_to').val();

        var copy_to = $('#Copy_to option:selected')
            .map(function () {
                return $(this).text().trim();
            })
            .get()
            .join(', ');
        console.log("Copy To:", copy_to)

        var date_needed = $('#Date_Needed').val();
        var special_instr = $('#special_instruction').val();

        ///////////////////// 3rd phase Contract Details//////////////////////////

        var reseller = $('#Reseller').val();
        var reseller_contact = $('#reseller_contact_info').val();
        var reseller_phone_email = $('#reseller_phone_email').val();
        var enduser_name = $('#end_user_name').val();
        var enduser_contact = $('#end_user_contact').val();
        var enduser_email = $('#end_user_email').val();
        var enduser_location = $('#end_user_loc').val();

        ///////////////////// 4th phase Activity Summary Report //////////////////////////

        var Act_date = $('#act_date').val();
        var Activity_type = $('#Activity_Type').val();
        var Program = $('#program').val();

        // Assuming Product_line is an array
        var Product_line = $('#product_line').val();

        // Trim each element in the array
        for (var i = 0; i < Product_line.length; i++) {
            Product_line[i] = Product_line[i].trim();
        }

        var Time_expected1 = $('#time_expected1').val();
        var Time_reported1 = $('#time_reported1').val();
        var Time_exited1 = $('#time_exited1').val();

        var engineer_name = $('#engineers_modal_two').val();

        var Venue = $('#venue').val();
        var Send_copy_to = $('#sendcopyto').val();

        var formData = [];
        $(".participantposition").each(function () {
            var participant = $(this).find(".participant").val();
            var position = $(this).find(".position").val();
            if (participant !== undefined && position !== undefined && participant !== "" && position !== "") {
                formData.push({ participant: participant, position: position });
            }
        });

        console.log("Data:", formData);

        ///////////////////// 5th phase Activity Summary Report //////////////////////////

        var customer_req = $('#customerReqfield').val();
        var Activity_Done = $('#activity_donefield').val();
        var Agreements = $('#Agreementsfield').val();

        console.log("Customer:", customer_req);
        console.log("Activity Done:", Activity_Done);
        console.log("Agreements:", Agreements);

        ///////////////////// 6th phase Activity Summary Report //////////////////////////

        var ActionPlanRecommendation = [];
        $(".actionplan").each(function () {
            var plantarget = $(this).find(".PlanTarget").val();
            var details = $(this).find(".Details").val();
            var planowner = $(this).find(".PlanOwner").val();
            if (plantarget !== undefined && details !== undefined && planowner !== undefined
                && plantarget !== "" && details !== "" && planowner !== "") {
                ActionPlanRecommendation.push({ plantarget: plantarget, details: details, planowner: planowner });
            }
        });

        console.log("Data:", ActionPlanRecommendation);

        console.log("Time Reported:", Time_reported1);
        console.log("Time Expected:", Time_expected1);
        console.log("Time Exited:", Time_exited1);


        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        // Make the first AJAX request
        $.ajax({
            type: 'POST',
            url: '/tab-activity/index/saveclonedata',
            data: {
                report: report,
                status: status,
                projname: projname,
                projtype: projtype,
                reference_num: reference_num,

                act_details: act_details,
                act_details_req: act_details_req,
                product_engr: product_engr,
                copy_to: copy_to,
                date_filed: date_filed,
                act_details_activity: act_details_activity,
                date_needed: date_needed,
                special_instr: special_instr,

                reseller: reseller,
                reseller_contact: reseller_contact,
                reseller_phone_email: reseller_phone_email,
                enduser_name: enduser_name,
                enduser_contact: enduser_contact,
                enduser_email: enduser_email,
                enduser_location: enduser_location,

                Act_date: Act_date,
                Activity_type: Activity_type,
                Program: Program,
                Product_line: Product_line,
                Time_expected1: Time_expected1,
                Time_reported1: Time_reported1,
                Time_exited1: Time_exited1,
                engineer_name: engineer_name,
                Venue: Venue,
                Send_copy_to: Send_copy_to,

                formData: formData,

                customer_req: customer_req,
                Activity_Done: Activity_Done,
                Agreements: Agreements,

                ActionPlanRecommendation: ActionPlanRecommendation,
            },
            success: function (response) {
                console.log('Response from server:', response);
                if (response.ar_id) {
                    console.log('Generated ar_id:', response.ar_id);

                    // Check if a file has been uploaded
                    var file_data = $('#upload_file').prop('files')[0];
                    if (file_data) {
                        var form_data = new FormData();
                        form_data.append('file', file_data);
                        form_data.append('ar_id', response.ar_id); // Append ar_id to FormData

                        // Log FormData entries
                        form_data.forEach(function (value, key) {
                            console.log(key, value);
                        });

                        // Log the file_data directly
                        console.log("File Data:", form_data.get('file'));

                        // Make the second AJAX request
                        $.ajax({
                            url: '/tab-activity/index/getImage',
                            dataType: 'text', // what to expect back from the PHP script, if anything
                            cache: false,
                            contentType: false,
                            processData: false,
                            data: form_data,
                            type: 'post',
                            success: function (output) {
                                console.log('Response from server:', output);
                                // Hide loading overlay and enable screen
                                $("#loading-overlay").hide();
                                alert("Data saved successfully!");
                                // Close the modal
                                $('#exampleModal').modal('hide');
                                // Refresh the page
                                location.reload();


                            },
                            error: function (xhr, status, error) {
                                console.error('Error:', error);
                                // Hide loading overlay and enable screen
                                $("#loading-overlay").hide();
                                alert("Error saving file.");


                            }
                        });
                    } else {
                        console.log('No file uploaded.');
                        // Hide loading overlay and enable screen
                        $("#loading-overlay").hide();
                        alert("Data saved successfully!");
                        $('#exampleModal').modal('hide');
                        location.reload();


                    }
                } else {
                    // Hide loading overlay and enable screen
                    $("#loading-overlay").hide();
                    alert("Error saving data.");



                }
            },
            error: function (xhr, status, error) {
                console.error('Error:', error);
                // Hide loading overlay and enable screen
                $("#loading-overlay").hide();
                alert("Error saving data.");

            }
        });
    });
});
// function validateFormData() {
//     var report = $('#reportDropdown1').val();
//     var status = $('#statusDropdown1').val();

//     var Product_line = $('#product_line').val();
//     for (var i = 0; i < Product_line.length; i++) {
//         Product_line[i] = Product_line[i].trim();
//     }

//     var requiredFields = [];

//     // Add conditional validation based on report and status values
//     if (report === "Support Request" && status === "Pending") {
//         requiredFields.push(
//             ////////////////////// Activity Details ///////////////////////////////
//             { value: $('#act_details_requester').val(), name: 'Activity Details Requester' },
//             { value: $('#engineers_modal option:selected').val(), name: 'Product Engineers Only' },
//             { value: $('#Date_Filed').val(), name: 'Date Filed' },
//             { value: $('#act_details_activity').val(), name: 'Activity Details' },
//             { value: $('#Copy_to option:selected').val(), name: 'Copy To' },
//             { value: $('#Date_Needed').val(), name: 'Date Needed' },
//             { value: $('#special_instruction').val(), name: 'Special Instruction' },
//             { value: $('#Ref_No').val(), name: 'Reference Number' },
//             // { value: $('#Activity_details').val(), name: 'Activity Details' },

//             ////////////////////// Contract Details ///////////////////////////////
//             { value: $('#Reseller').val(), name: 'Reseller' },
//             { value: $('#reseller_contact_info').val(), name: 'Reseller Contact' },
//             { value: $('#reseller_phone_email').val(), name: 'Reseller Phone/Email' },
//             { value: $('#end_user_name').val(), name: 'End User Name' },
//             { value: $('#end_user_contact').val(), name: 'End User Contact' },
//             { value: $('#end_user_email').val(), name: 'End User Email' },
//             { value: $('#end_user_loc').val(), name: 'End User Location' },
//         );
//     }

//     if (report === "Support Request" && (status === "Cancelled" || status === "Activity Report being created" || status === "Completed")) {
//         requiredFields.push(

//             ////////////////////// Activity Details ///////////////////////////////
//             { value: $('#act_details_requester').val(), name: 'Activity Details Requester' },
//             { value: $('#engineers_modal option:selected').val(), name: 'Product Engineers Only' },
//             { value: $('#Date_Filed').val(), name: 'Date Filed' },
//             { value: $('#act_details_activity').val(), name: 'Activity Details' },
//             { value: $('#Copy_to option:selected').val(), name: 'Copy To' },
//             { value: $('#Date_Needed').val(), name: 'Date Needed' },
//             { value: $('#special_instruction').val(), name: 'Special Instruction' },
//             { value: $('#Ref_No').val(), name: 'Reference Number' },
//             // { value: $('#Activity_details').val(), name: 'Activity Details' },

//             ////////////////////// Contract Details ///////////////////////////////
//             { value: $('#Reseller').val(), name: 'Reseller' },
//             { value: $('#reseller_contact_info').val(), name: 'Reseller Contact' },
//             { value: $('#reseller_phone_email').val(), name: 'Reseller Phone/Email' },
//             { value: $('#end_user_name').val(), name: 'End User Name' },
//             { value: $('#end_user_contact').val(), name: 'End User Contact' },
//             { value: $('#end_user_email').val(), name: 'End User Email' },
//             { value: $('#end_user_loc').val(), name: 'End User Location' },

//             ////////////////////// Activity Summary Report ///////////////////////////////
//             { value: $('#act_date').val(), name: 'Activity Date' },
//             { value: $('#Activity_Type').val(), name: 'Activity Type' },
//             { value: $('#program').val(), name: 'Program' },
//             { value: Product_line.join(', '), name: 'Product Line' },
//             { value: $('#time_expected1').val(), name: 'Time Expected' },
//             { value: $('#time_reported1').val(), name: 'Time Reported' },
//             { value: $('#time_exited1').val(), name: 'Time Exited' },
//             { value: $('#engineers_modal_two option:selected').val(), name: 'Engineers' },
//             { value: $('#venue').val(), name: 'Venue' },
//             { value: $('#sendcopyto').val(), name: 'Send Copy To' },

//             ////////////////// Customer, Activity Done, Agreements //////////////////////

//             { value: $('#customerReqfield').val(), name: 'Customer Request' },
//             { value: $('#activity_donefield').val(), name: 'Activity Done' },
//             { value: $('#Agreementsfield').val(), name: 'Agreements' },
//         );
       
//     }


//     if ((report === 'iSupport Services' || report === 'Client Calls' || report === 'Partner Enablement/Recruitment' || report === 'Supporting Activity') && status === 'Pending') {
//         requiredFields.push(
//                  /////// Activity Details /////////////////////////////////////////////
//                 { value: $('#Activity_details').val(), name: 'Activity Details' },

//                 ////////////////////// Contract Details ///////////////////////////////
//                 { value: $('#Reseller').val(), name: 'Reseller' },
//                 { value: $('#reseller_contact_info').val(), name: 'Reseller Contact' },
//                 { value: $('#reseller_phone_email').val(), name: 'Reseller Phone/Email' },
//                 { value: $('#end_user_name').val(), name: 'End User Name' },
//                 { value: $('#end_user_contact').val(), name: 'End User Contact' },
//                 { value: $('#end_user_email').val(), name: 'End User Email' },
//                 { value: $('#end_user_loc').val(), name: 'End User Location' },

//                 ////////////////////// Activity Summary Report ///////////////////////////////
//                  { value: $('#act_date').val(), name: 'Activity Date' },
//                  { value: $('#Activity_Type').val(), name: 'Activity Type' },
//                  { value: $('#program').val(), name: 'Program' },
//                  { value: Product_line.join(', '), name: 'Product Line' },
//                  { value: $('#time_expected1').val(), name: 'Time Expected' },
//                  { value: $('#time_reported1').val(), name: 'Time Reported' },
//                  { value: $('#time_exited1').val(), name: 'Time Exited' },
//                  { value: $('#engineers_modal_two option:selected').val(), name: 'Engineers' },
//                  { value: $('#venue').val(), name: 'Venue' },
//                  { value: $('#sendcopyto').val(), name: 'Send Copy To' },
//         );
//     }

//     if ((report === 'iSupport Services' || report === 'Client Calls' || report === 'Partner Enablement/Recruitment' || report === 'Supporting Activity') && (status === 'Cancelled' || status === 'Activity Report being created' || status === 'Completed')) {
//         requiredFields.push(
//                 /////// Activity Details /////////////////////////////////////////////
//                 { value: $('#Activity_details').val(), name: 'Activity Details' },

//                 ////////////////////// Contract Details ///////////////////////////////
//                 { value: $('#Reseller').val(), name: 'Reseller' },
//                 { value: $('#reseller_contact_info').val(), name: 'Reseller Contact' },
//                 { value: $('#reseller_phone_email').val(), name: 'Reseller Phone/Email' },
//                 { value: $('#end_user_name').val(), name: 'End User Name' },
//                 { value: $('#end_user_contact').val(), name: 'End User Contact' },
//                 { value: $('#end_user_email').val(), name: 'End User Email' },
//                 { value: $('#end_user_loc').val(), name: 'End User Location' },

//                 ////////////////////// Activity Summary Report ///////////////////////////////
//                  { value: $('#act_date').val(), name: 'Activity Date' },
//                  { value: $('#Activity_Type').val(), name: 'Activity Type' },
//                  { value: $('#program').val(), name: 'Program' },
//                  { value: Product_line.join(', '), name: 'Product Line' },
//                  { value: $('#time_expected1').val(), name: 'Time Expected' },
//                  { value: $('#time_reported1').val(), name: 'Time Reported' },
//                  { value: $('#time_exited1').val(), name: 'Time Exited' },
//                  { value: $('#engineers_modal_two option:selected').val(), name: 'Engineers' },
//                  { value: $('#venue').val(), name: 'Venue' },
//                  { value: $('#sendcopyto').val(), name: 'Send Copy To' },

//                 ////////////////// Customer, Activity Done, Agreements //////////////////////
//                  { value: $('#customerReqfield').val(), name: 'Customer Request' },
//                  { value: $('#activity_donefield').val(), name: 'Activity Done' },
//                  { value: $('#Agreementsfield').val(), name: 'Agreements' },
//         );
//     }

//     if (report === 'Internal Enablement' && status === 'Pending') {
//         requiredFields.push( 

//             /////// Activity Details /////////////////////////////////////////////
//             { value: $('#Activity_details').val(), name: 'Activity Details' },

//              ////////////////////// Activity Summary Report ///////////////////////////////
//              { value: $('#act_date').val(), name: 'Activity Date' },
//              { value: $('#Activity_Type').val(), name: 'Activity Type' },
//              { value: $('#program').val(), name: 'Program' },
//              { value: Product_line.join(', '), name: 'Product Line' },
//              { value: $('#time_expected1').val(), name: 'Time Expected' },
//              { value: $('#time_reported1').val(), name: 'Time Reported' },
//              { value: $('#time_exited1').val(), name: 'Time Exited' },
//              { value: $('#engineers_modal_two option:selected').val(), name: 'Engineers' },
//              { value: $('#venue').val(), name: 'Venue' },
//              { value: $('#sendcopyto').val(), name: 'Send Copy To' },
//         );
//     }

//     if (report === 'Internal Enablement' && (status === 'Cancelled' || status === 'Activity Report being created' || status === 'Completed')) {
//         requiredFields.push( 
//             /////// Activity Details /////////////////////////////////////////////
//             { value: $('#Activity_details').val(), name: 'Activity Details' },

//              ////////////////////// Activity Summary Report ///////////////////////////////
//              { value: $('#act_date').val(), name: 'Activity Date' },
//              { value: $('#Activity_Type').val(), name: 'Activity Type' },
//              { value: $('#program').val(), name: 'Program' },
//              { value: Product_line.join(', '), name: 'Product Line' },
//              { value: $('#time_expected1').val(), name: 'Time Expected' },
//              { value: $('#time_reported1').val(), name: 'Time Reported' },
//              { value: $('#time_exited1').val(), name: 'Time Exited' },
//              { value: $('#engineers_modal_two option:selected').val(), name: 'Engineers' },
//              { value: $('#venue').val(), name: 'Venue' },
//              { value: $('#sendcopyto').val(), name: 'Send Copy To' },

//                  ////////////////// Customer, Activity Done, Agreements //////////////////////

//             { value: $('#customerReqfield').val(), name: 'Customer Request' },
//             { value: $('#activity_donefield').val(), name: 'Activity Done' },
//             { value: $('#Agreementsfield').val(), name: 'Agreements' },

//         );
//     }
//         ///////////////////////////// Skills Development //////////////////////////
//         if ((report === 'Skills Development' || report === 'Others') && (status === 'Pending' || status === 'Cancelled' || status === 'Activity Report being created' || status === 'Completed')) {
//             requiredFields.push( 

//             /////// Activity Details /////////////////////////////////////////////
//             { value: $('#Activity_details').val(), name: 'Activity Details' },

//              ////////////////////// Activity Summary Report ///////////////////////////////
//              { value: $('#act_date').val(), name: 'Activity Date' },
//              { value: $('#Activity_Type').val(), name: 'Activity Type' },
//              { value: $('#program').val(), name: 'Program' },
//              { value: Product_line.join(', '), name: 'Product Line' },
//              { value: $('#time_expected1').val(), name: 'Time Expected' },
//              { value: $('#time_reported1').val(), name: 'Time Reported' },
//              { value: $('#time_exited1').val(), name: 'Time Exited' },
//              { value: $('#engineers_modal_two option:selected').val(), name: 'Engineers' },
//              { value: $('#venue').val(), name: 'Venue' },
//              { value: $('#sendcopyto').val(), name: 'Send Copy To' },
//             ); 
//         }


//     // Add other fields that are always required
//     requiredFields.push(
//         { value: $('#reportDropdown1').val(), name: 'Report' },
//         { value: $('#statusDropdown1').val(), name: 'Status' },

//     );

//     for (var i = 0; i < requiredFields.length; i++) {
//         var field = requiredFields[i];
//         if (field.value === undefined || field.value === "") {
//             alert(field.name + " is required.");
//             return false;
//         }
//     }
//     return true;
// }

function validateFormData() {
    var report = $('#reportDropdown1').val();
    var status = $('#statusDropdown1').val();

    var Product_line = $('#product_line').val();
    for (var i = 0; i < Product_line.length; i++) {
        Product_line[i] = Product_line[i].trim();
    }

    var requiredFields = [];

    // Reset all fields to remove previous error class
    $('input, select, textarea').removeClass('error');

    // Add conditional validation based on report and status values
    if (report === "Support Request" && status === "Pending") {
        requiredFields.push(
            ////////////////////// Activity Details ///////////////////////////////
            { element: $('#act_details_requester'), name: 'Activity Details Requester' },
            { element: $('#engineers_modal'), name: 'Product Engineers Only' },
            { element: $('#Date_Filed'), name: 'Date Filed' },
            { element: $('#act_details_activity'), name: 'Activity Details' },
            { element: $('#Copy_to'), name: 'Copy To' },
            { element: $('#Date_Needed'), name: 'Date Needed' },
            { element: $('#special_instruction'), name: 'Special Instruction' },
            { element: $('#Ref_No'), name: 'Reference Number' },
            ////////////////////// Contract Details ///////////////////////////////
            { element: $('#Reseller'), name: 'Reseller' },
            { element: $('#reseller_contact_info'), name: 'Reseller Contact' },
            { element: $('#reseller_phone_email'), name: 'Reseller Phone/Email' },
            { element: $('#end_user_name'), name: 'End User Name' },
            { element: $('#end_user_contact'), name: 'End User Contact' },
            { element: $('#end_user_email'), name: 'End User Email' },
            { element: $('#end_user_loc'), name: 'End User Location' }
        );
    }

    if (report === "Support Request" && (status === "Cancelled" || status === "Activity Report being created" || status === "Completed")) {
        requiredFields.push(
            ////////////////////// Activity Details ///////////////////////////////
            { element: $('#act_details_requester'), name: 'Activity Details Requester' },
            { element: $('#engineers_modal'), name: 'Product Engineers Only' },
            { element: $('#Date_Filed'), name: 'Date Filed' },
            { element: $('#act_details_activity'), name: 'Activity Details' },
            { element: $('#Copy_to'), name: 'Copy To' },
            { element: $('#Date_Needed'), name: 'Date Needed' },
            { element: $('#special_instruction'), name: 'Special Instruction' },
            { element: $('#Ref_No'), name: 'Reference Number' },
            ////////////////////// Contract Details ///////////////////////////////
            { element: $('#Reseller'), name: 'Reseller' },
            { element: $('#reseller_contact_info'), name: 'Reseller Contact' },
            { element: $('#reseller_phone_email'), name: 'Reseller Phone/Email' },
            { element: $('#end_user_name'), name: 'End User Name' },
            { element: $('#end_user_contact'), name: 'End User Contact' },
            { element: $('#end_user_email'), name: 'End User Email' },
            { element: $('#end_user_loc'), name: 'End User Location' },
            ////////////////////// Activity Summary Report ///////////////////////////////
            { element: $('#act_date'), name: 'Activity Date' },
            { element: $('#Activity_Type'), name: 'Activity Type' },
            { element: $('#program'), name: 'Program' },
            { element: $('#product_line'), name: 'Product Line' },
            { element: $('#time_expected1'), name: 'Time Expected' },
            { element: $('#time_reported1'), name: 'Time Reported' },
            { element: $('#time_exited1'), name: 'Time Exited' },
            { element: $('#engineers_modal_two'), name: 'Engineers' },
            { element: $('#venue'), name: 'Venue' },
            { element: $('#sendcopyto'), name: 'Send Copy To' },
            ////////////////// Customer, Activity Done, Agreements //////////////////////
            { element: $('#customerReqfield'), name: 'Customer Request' },
            { element: $('#activity_donefield'), name: 'Activity Done' },
            { element: $('#Agreementsfield'), name: 'Agreements' }
        );
    }

    if ((report === 'iSupport Services' || report === 'Client Calls' || report === 'Partner Enablement/Recruitment' || report === 'Supporting Activity') && status === 'Pending') {
        requiredFields.push(

            ////////////////////// Project Details ////////////////////////////////
      
            { element: $('#projtype_button1'), name: 'Project Type' },
            { element: $('#myDropdown1  option:selected'), name: 'Project Name' },

            ////////////////////// Activity Details ///////////////////////////////
            { element: $('#Activity_details'), name: 'Activity Details' },
            ////////////////////// Contract Details ///////////////////////////////
            { element: $('#Reseller'), name: 'Reseller' },
            { element: $('#reseller_contact_info'), name: 'Reseller Contact' },
            { element: $('#reseller_phone_email'), name: 'Reseller Phone/Email' },
            { element: $('#end_user_name'), name: 'End User Name' },
            { element: $('#end_user_contact'), name: 'End User Contact' },
            { element: $('#end_user_email'), name: 'End User Email' },
            { element: $('#end_user_loc'), name: 'End User Location' },
            ////////////////////// Activity Summary Report ///////////////////////////////
            { element: $('#act_date'), name: 'Activity Date' },
            { element: $('#Activity_Type'), name: 'Activity Type' },
            { element: $('#program'), name: 'Program' },
            { element: $('#product_line'), name: 'Product Line' },
            { element: $('#time_expected1'), name: 'Time Expected' },
            { element: $('#time_reported1'), name: 'Time Reported' },
            { element: $('#time_exited1'), name: 'Time Exited' },
            { element: $('#engineers_modal_two'), name: 'Engineers' },
            { element: $('#venue'), name: 'Venue' },
            { element: $('#sendcopyto'), name: 'Send Copy To' }
        );
    }

    if ((report === 'iSupport Services' || report === 'Client Calls' || report === 'Partner Enablement/Recruitment' || report === 'Supporting Activity') && (status === 'Cancelled' || status === 'Activity Report being created' || status === 'Completed')) {
        requiredFields.push(
            ////////////////////// Project Details ////////////////////////////////
      
            { element: $('#projtype_button1'), name: 'Project Type' },
            { element: $('#myDropdown1  option:selected'), name: 'Project Name' },

            ////////////////////// Activity Details ///////////////////////////////
            { element: $('#Activity_details'), name: 'Activity Details' },
            ////////////////////// Contract Details ///////////////////////////////
            { element: $('#Reseller'), name: 'Reseller' },
            { element: $('#reseller_contact_info'), name: 'Reseller Contact' },
            { element: $('#reseller_phone_email'), name: 'Reseller Phone/Email' },
            { element: $('#end_user_name'), name: 'End User Name' },
            { element: $('#end_user_contact'), name: 'End User Contact' },
            { element: $('#end_user_email'), name: 'End User Email' },
            { element: $('#end_user_loc'), name: 'End User Location' },
            ////////////////////// Activity Summary Report ///////////////////////////////
            { element: $('#act_date'), name: 'Activity Date' },
            { element: $('#Activity_Type'), name: 'Activity Type' },
            { element: $('#program'), name: 'Program' },
            { element: $('#product_line'), name: 'Product Line' },
            { element: $('#time_expected1'), name: 'Time Expected' },
            { element: $('#time_reported1'), name: 'Time Reported' },
            { element: $('#time_exited1'), name: 'Time Exited' },
            { element: $('#engineers_modal_two'), name: 'Engineers' },
            { element: $('#venue'), name: 'Venue' },
            { element: $('#sendcopyto'), name: 'Send Copy To' },
            ////////////////// Customer, Activity Done, Agreements //////////////////////
            { element: $('#customerReqfield'), name: 'Customer Request' },
            { element: $('#activity_donefield'), name: 'Activity Done' },
            { element: $('#Agreementsfield'), name: 'Agreements' }
        );
    }

    if (report === 'Internal Enablement' && status === 'Pending') {
        requiredFields.push(
            ////////////////////// Activity Details ///////////////////////////////
            { element: $('#Activity_details'), name: 'Activity Details' },
            ////////////////////// Activity Summary Report ///////////////////////////////
            { element: $('#act_date'), name: 'Activity Date' },
            { element: $('#Activity_Type'), name: 'Activity Type' },
            { element: $('#program'), name: 'Program' },
            { element: $('#product_line'), name: 'Product Line' },
            { element: $('#time_expected1'), name: 'Time Expected' },
            { element: $('#time_reported1'), name: 'Time Reported' },
            { element: $('#time_exited1'), name: 'Time Exited' },
            { element: $('#engineers_modal_two'), name: 'Engineers' },
            { element: $('#venue'), name: 'Venue' },
            { element: $('#sendcopyto'), name: 'Send Copy To' }
        );
    }

    if (report === 'Internal Enablement' && (status === 'Cancelled' || status === 'Activity Report being created' || status === 'Completed')) {
        requiredFields.push(
            ////////////////////// Activity Details ///////////////////////////////
            { element: $('#Activity_details'), name: 'Activity Details' },
            ////////////////////// Activity Summary Report ///////////////////////////////
            { element: $('#act_date'), name: 'Activity Date' },
            { element: $('#Activity_Type'), name: 'Activity Type' },
            { element: $('#program'), name: 'Program' },
            { element: $('#product_line'), name: 'Product Line' },
            { element: $('#time_expected1'), name: 'Time Expected' },
            { element: $('#time_reported1'), name: 'Time Reported' },
            { element: $('#time_exited1'), name: 'Time Exited' },
            { element: $('#engineers_modal_two'), name: 'Engineers' },
            { element: $('#venue'), name: 'Venue' },
            { element: $('#sendcopyto'), name: 'Send Copy To' },
            ////////////////// Customer, Activity Done, Agreements //////////////////////
            { element: $('#customerReqfield'), name: 'Customer Request' },
            { element: $('#activity_donefield'), name: 'Activity Done' },
            { element: $('#Agreementsfield'), name: 'Agreements' }
        );
    }
    if ((report === 'Skills Development' || report === 'Others') && (status === 'Pending' || status === 'Cancelled' || status === 'Activity Report being created' || status === 'Completed')) {
        requiredFields.push(
            ////////////////////// Activity Details ///////////////////////////////
            { element: $('#Activity_details'), name: 'Activity Details' },
     
            ////////////////////// Activity Summary Report ///////////////////////////////
            { element: $('#act_date'), name: 'Activity Date' },
            { element: $('#Activity_Type'), name: 'Activity Type' },
            { element: $('#program'), name: 'Program' },
            { element: $('#product_line'), name: 'Product Line' },
            { element: $('#time_expected1'), name: 'Time Expected' },
            { element: $('#time_reported1'), name: 'Time Reported' },
            { element: $('#time_exited1'), name: 'Time Exited' },
            { element: $('#engineers_modal_two'), name: 'Engineers' },
            { element: $('#venue'), name: 'Venue' },
            { element: $('#sendcopyto'), name: 'Send Copy To' }
        );
    }
    
    // Add other fields that are always required
    requiredFields.push(
        { element: $('#reportDropdown1'), name: 'Report' },
        { element: $('#statusDropdown1'), name: 'Status' }
    );

    for (var i = 0; i < requiredFields.length; i++) {
        var field = requiredFields[i];
        var value = field.element.val();
        
        if (value === undefined || value === "" || (field.element.is("select") && !field.element.find("option:selected").val())) {
            alert(field.name + " is required.");
            field.element.addClass('error'); // Add error class
            return false;
        }
    }
    
    return true;
}























