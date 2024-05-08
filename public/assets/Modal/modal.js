var originalReferenceNumber;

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


//////////////////////// Action Plan / Recommendation Cloning//////////////////////////////////

$(document).ready(function () {
    $(".card-body").on("click", ".add-field", function () {
        var clonefields = $(".cloned-action-plan-recommendation-modal:first").clone();

        // Show both "Add" and "Remove" buttons in the new clone
        clonefields.find('.add-field, .remove-field').show();

        // Append the clones to their respective containers
        $(this).closest('.cloned-action-plan-recommendation-modal').after(clonefields);
    });

    // Remove participant and position field
    $(".card-body").on("click", ".remove-field", function () {
        $(this).closest('.cloned-action-plan-recommendation-modal').remove();
    });

    // Initially hide the "Remove" button in the template
    $(".cloned-action-plan-recommendation-modal:first .remove-field").hide();
});

////////////////////////// Select2 Engineer //////////////////////////////////

$(document).ready(function () {
    $('#exampleModal').on('shown.bs.modal', function () {
        $('#engineers_modal, #engineers_modal_two').select2({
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

////////////////////////// Select2 Time  //////////////////////////////////

$(document).ready(function () {
    $('#exampleModal').on('shown.bs.modal', function () {
        // Initialize Select2 for the engineers dropdown
        $('#time_exited').select2({
            width: '60%',
            dropdownParent: $('#exampleModal .modal-content'),
            ajax: {
                url: '/tab-activity/create-activity/getTime',
                dataType: 'json',
                data: function (params) {
                    return {
                        term: params.term, // Pass the search term to the server
                    };
                },
                processResults: function (response) {
                    return {
                        results: response.data
                    };
                }
            }
        }).on('select2:select', function (e) {
            // On selection, get the ID and set it as the value of a hidden input field
            $('#time_exited_id').val(e.params.data.id);
        });
    });
});

////////////////////////// Select2 Time Reported //////////////////////////////////

$(document).ready(function () {
    $('#exampleModal').on('shown.bs.modal', function () {
        // Initialize Select2 for the engineers dropdown
        $('#time_reported').select2({
            width: '60%',
            dropdownParent: $('#exampleModal .modal-content'),
            ajax: {
                url: '/tab-activity/create-activity/getTime',
                dataType: 'json',
                data: function (params) {
                    return {
                        term: params.term, // Pass the search term to the server
                    };
                },
                processResults: function (response) {
                    return {
                        results: response.data
                    };
                }
            }
        }).on('select2:select', function (e) {
            // On selection, get the ID and set it as the value of a hidden input field
            $('#time_reported_id').val(e.params.data.id);
        });
    });
});

////////////////////////// Select2 Time Expected //////////////////////////////////

$(document).ready(function () {
    $('#exampleModal').on('shown.bs.modal', function () {
        // Initialize Select2 for the engineers dropdown
        $('#time_expected').select2({
            width: '60%',
            dropdownParent: $('#exampleModal .modal-content'),
            ajax: {
                url: '/tab-activity/create-activity/getTime',
                dataType: 'json',
                data: function (params) {
                    return {
                        term: params.term, // Pass the search term to the server
                    };
                },
                processResults: function (response) {
                    return {
                        results: response.data
                    };
                }
            }
        }).on('select2:select', function (e) {
            // On selection, get the ID and set it as the value of a hidden input field
            $('#time_expected_id').val(e.params.data.id);
        });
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

    // Save button click event
    $('#saveButton').click(function () {
        toggleInputs(true); // Disable inputs
        toggleButtons(false); // Show forward and clone buttons
    });

    // Save button click event
    // $('#saveCloneButton').click(function () {
   
    //     /// Report Details 
    //     ///////////////////// 1st phase  Header //////////////////////////
    //     var report = $('#reportDropdown1').val();
    //     var status = $('#statusDropdown1').val();
    //     var projtype = $('#projtype_button1').val();
    //     var projname = $('#myDropdown1  option:selected').text().trim();
    //     var reference_num = $('#reference_no .reference_no').text();

    //     ///////////////////// 2nd phase Activity Details //////////////////////////
    //     var act_details = $('#Activity_details').val();
    //     var act_details_req = $('#act_details_requester').val();
    //     var product_engr = $('#engineers_modal option:selected')
    //         .map(function () {
    //             return $(this).text().trim();
    //         })
    //         .get()
    //         .join(', ');
    //     var date_filed = $('#Date_Filed').val();
    //     var act_details_activity = $('#act_details_activity').val();
    //     // var copy_to = $('#send_copy_to').val();
    //     var date_needed = $('#Date_Needed').val();
    //     var special_instr = $('#special_instruction').val();

    //     ///////////////////// 3rd phase Contract Details//////////////////////////

    //     var reseller = $('#Reseller').val();
    //     var reseller_contact = $('#reseller_contact_info').val();
    //     var reseller_phone_email = $('#reseller_phone_email').val();
    //     var enduser_name = $('#end_user_name').val();
    //     var enduser_contact = $('#end_user_contact').val();
    //     var enduser_email = $('#end_user_email').val();
    //     var enduser_location = $('#end_user_loc').val();

    //     ///////////////////// 4th phase Activity Summary Report //////////////////////////

    //     var Act_date = $('#act_date').val();
    //     var Activity_type = $('#Activity_Type').val();
    //     var Program = $('#program').val();

    //     // Assuming Product_line is an array
    //     var Product_line = $('#product_line').val();

    //     // Trim each element in the array
    //     for (var i = 0; i < Product_line.length; i++) {
    //         Product_line[i] = Product_line[i].trim();
    //     }

    //     var Time_expected = $('#time_expected').val();
    //     var Time_reported = $('#time_reported').val();
    //     var Time_exited = $('#time_exited').val();

    //     var engineer_name = $('#engineers_modal_two').val();

    //     var Venue = $('#venue').val();
    //     var Send_copy_to = $('#exampleFormControlTextarea1').val();


    //     console.log("Activity Date:", Act_date);
    //     console.log("Activity Type:", Activity_type);
    //     console.log("Program:", Program);
    //     console.log("Product Line:", Product_line);
    //     console.log("Time Expected:", Time_expected);
    //     console.log("Time Reported:", Time_reported);
    //     console.log("Time Exited:", Time_exited);
    //     console.log("Engineer Name:", engineer_name);
    //     console.log("Venue:", Venue);
    //     console.log("Send Copy To:", Send_copy_to);

    //     var formData = [];
    //     $(".row").each(function() {
    //         var participant = $(this).find(".participant").val();
    //         var position = $(this).find(".position").val();
    //         formData.push({ participant: participant, position: position });
    //     });

    //     console.log("Data:", formData);

    //     $.ajaxSetup({
    //         headers: {
    //             'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    //         }
    //     });


    //     $.ajax({
    //         type: 'POST',
    //         url: '/tab-activity/index/saveclonedata1',
    //         data: {
    //             report: report,
    //             status: status,
    //             projname: projname,
    //             projtype: projtype,
    //             reference_num: reference_num,

    //             act_details: act_details,
    //             act_details_req: act_details_req,
    //             product_engr: product_engr,
    //             date_filed: date_filed,
    //             act_details_activity: act_details_activity,
    //             date_needed: date_needed,
    //             special_instr: special_instr,

    //             reseller: reseller,
    //             reseller_contact: reseller_contact,
    //             reseller_phone_email: reseller_phone_email,
    //             enduser_name: enduser_name,
    //             enduser_contact: enduser_contact,
    //             enduser_email: enduser_email,
    //             enduser_location: enduser_location,

    //             Act_date: Act_date,
    //             Activity_type: Activity_type,
    //             Program: Program,
    //             Product_line: Product_line,
    //             Time_expected: Time_expected,
    //             Time_reported: Time_reported,
    //             Time_exited: Time_exited,
    //             engineer_name: engineer_name,
    //             Venue: Venue,
    //             Send_copy_to: Send_copy_to,


    //         },
    //         success: function (response) {
    //             console.log('Response from server:', response);
    //         },
    //         error: function (xhr, status, error) {
    //             // Handle error response if needed
    //         }
    //     });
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

        $("#reportDropdown1").val("");
        $("#statusDropdown1").val("");
        $("#projtype_button1").val("");
        $('#myDropdown1').empty();

        // Revert back to the original reference number
        $('#reference_no .reference_no').text(originalReferenceNumber);
        $('#Ref_No').val(originalReferenceNumber);
    });


});

$(document).ready(function() {

    // $('#saveCloneButton').click(function () {
        $("#saveCloneButton").off("click").on("click", function() {
   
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
        var date_filed = $('#Date_Filed').val();
        var act_details_activity = $('#act_details_activity').val();
        // var copy_to = $('#send_copy_to').val();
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

        var Time_expected = $('#time_expected').val();
        var Time_reported = $('#time_reported').val();
        var Time_exited = $('#time_exited').val();

        var engineer_name = $('#engineers_modal_two').val();

        var Venue = $('#venue').val();
        var Send_copy_to = $('#exampleFormControlTextarea1').val();


        console.log("Activity Date:", Act_date);
        console.log("Activity Type:", Activity_type);
        console.log("Program:", Program);
        console.log("Product Line:", Product_line);
        console.log("Time Expected:", Time_expected);
        console.log("Time Reported:", Time_reported);
        console.log("Time Exited:", Time_exited);
        console.log("Engineer Name:", engineer_name);
        console.log("Venue:", Venue);
        console.log("Send Copy To:", Send_copy_to);

        var formData = [];
        $(".row").each(function() {
            var participant = $(this).find(".participant").val();
            var position = $(this).find(".position").val();
            if (participant !== undefined && position !== undefined && participant !== "" && position !== "") {
            formData.push({ participant: participant, position: position });
            }
        });        
        
        console.log("Data:", formData);

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });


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
                Time_expected: Time_expected,
                Time_reported: Time_reported,
                Time_exited: Time_exited,
                engineer_name: engineer_name,
                Venue: Venue,
                Send_copy_to: Send_copy_to,

                formData:formData


            },
            success: function (response) {
                console.log('Response from server:', response);
            },
            error: function (xhr, status, error) {
                // Handle error response if needed
            }
        });
    });
});









