///////////////////////////// Disable Formfields in Display ///////////////////////////
$(document).ready(function () {
    // Function to toggle the disabled attribute of input fields
    function toggleInputs(disabled) {
        $('.modal-body input, .modal-body textarea, .modal-body select').prop('disabled', disabled);
    }

    function toggleApproversInputs(disabled) {
        $('#approvers-container').find('input, button').prop('disabled', disabled);
        $('#add-approver').prop('disabled', disabled);
    }
    

    // Function to toggle visibility of buttons
    function toggleButtons(editMode) {
        if (editMode) {
            // Show save and cancel buttons
            $('#SaveChanges, #Cancel, #SendtoClient').show();
            $('#EditButton').hide();
        } else {
            $('#SaveChanges, #Cancel, #SendtoClient').hide();
            $('#EditButton').show();
        }
    }

    // Show modal event
    $('#edit_datatable_row').on('shown.bs.modal', function () {
        // Disable input fields initially
        toggleInputs(true);
        toggleButtons(false);
    });

    // Edit button click event
    $('#EditButton').click(function () {

        toggleInputs(true); // Enable inputs
        toggleButtons(true);
        // toggleApproversInputs(false);
    });

    // Cancel button click event
    $('#Cancel').click(function () {
        toggleInputs(true); // Disable inputs
        toggleButtons(false); // Show forward and clone buttons
        toggleApproversInputs(true);
    });


});


///////////////////////////// Engineer Name ////////////////////

$(document).ready(function () {
    $('#edit_datatable_row').on('shown.bs.modal', function () {
        $('#engineer').select2({
            width: '60%',
            dropdownParent: $('#edit_datatable_row .modal-content'),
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

// /////////////////////// -- Clickable Datatable -- //////////////////////
$(document).ready(function () {

    ///////////////////////// Auto-Populate Engineeer Dropdown //////////////////////////////
    function setEngineerName(clickedRow = null) {
        var EngrNameValue;
        if (clickedRow) {
            // If a row is clicked in the DataTable
            EngrNameValue = $(clickedRow).find('td').eq(1).text();
        } else {
            // Default to modal's context if no row is clicked
            EngrNameValue = $('#edit_datatable_row').find('td').eq(1).text();
        }

        if (EngrNameValue) {
            var engineerName = EngrNameValue.split(',');
            // Populate the second dropdown with ID #engineers_modal_two
            var engineersDropdownTwo = $('#engineer');
            engineersDropdownTwo.empty(); // Clear existing options
            engineerName.forEach(function (value) {
                engineersDropdownTwo.append(new Option(value.trim(), value.trim(), true, true));
            });
            engineersDropdownTwo.trigger('change'); // Update the Select2 dropdown

        }
    }

    /////////////////////// Display data from datatable into Modal /////////////////////
    $('#activity-accept-table tbody').on('click', 'tr', function () {
        // Get the column data
        var ActivityDate = $(this).find('td:eq(0)').text();
        // var engr = $(this).find('td:eq(1)').text();
        var Ref_No = $(this).find('td:eq(2)').text();
        var activ_details = $(this).find('td:eq(3)').text();
        var Reseller = $(this).find('td:eq(4)').text();
        var End_User = $(this).find('td:eq(5)').text();
        var Created_By = $(this).find('td:eq(10)').text();
        var proj_list = $(this).find('td:eq(11)').text();
        var Reseller_Contact = $(this).find('td:eq(12)').text();
        var EndUser_Contact = $(this).find('td:eq(13)').text();
        var Date_Created = $(this).find('td:eq(14)').text().trim();
        var act_Done = $(this).find('td:eq(15)').text();

        // Populate the modal with the captured project code and name
        $('#activity_date').val(ActivityDate);
        // $('#engineer').val(engr);
        setEngineerName(this);

        $('#refno').val(Ref_No);
        $('#activity_details').val(activ_details);
        $('#reseller').val(Reseller);
        $('#end_user').val(End_User);
        $('#created_by').val(Created_By);
        $('#Proj_Name').val(proj_list);
        $('#reseller_contact').val(Reseller_Contact);
        $('#EU_Contact').val(EndUser_Contact);
        $('#date').val(Date_Created);
        $('#Act_Done').val(act_Done);

        // Activate the modal
        $('#edit_datatable_row').modal('show');
    });
});


////////////////////////////////// Get Approvers /////////////////////////////////////

// $(document).ready(function () {
//     function generateApproverRow(index, data = {}) {
//         return `
//             <div class="row approver-row mt-2">
//                 <div class="col-md-2">
//                     <div class="form-group">
//                         <label for="company_name_${index}" class="form-label mb-2">Company Name:</label>
//                         <input type="text" class="form-control" id="company_name_${index}" value="${data.aaa_company || ''}"  required >
//                     </div>
//                 </div>
//                 <div class="col-md-2">
//                     <div class="form-group">
//                         <label for="approver_name_${index}" class="form-label mb-2">Approver Name:</label>
//                         <input type="text" class="form-control" id="approver_name_${index}" value="${data.aaa_name || ''}"  required>
//                     </div>
//                 </div>
//                 <div class="col-md-2">
//                     <div class="form-group">
//                         <label for="position_${index}" class="form-label mb-2">Position:</label>
//                         <input type="text" class="form-control" id="position_${index}" value="${data.aaa_position || ''}"  required>
//                     </div>
//                 </div>
//                 <div class="col-md-3">
//                     <div class="form-group">
//                         <label for="email_add_${index}" class="form-label mb-2">Email:</label>
//                         <input type="text" class="form-control" id="email_add_${index}" value="${data.aaa_email || ''}"  required>
//                     </div>
//                 </div>
//                 <div class="col-md-2 mt-2 d-flex align-items-end justify-content-start">
//                     <button type="button" class="btn btn-danger delete-approver" >Delete</button>
//                 </div>
//             </div>
//         `;
//     }

//     // Attach click event only once for the table rows
//     $('#activity-accept-table tbody').on('click', 'tr', function () {
     
//         var Ref_No = $(this).find('td:eq(2)').text();
       
//         $.ajaxSetup({
//             headers: {
//                 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
//             }
//         });

//         $.ajax({
//             url: '/tab-activity/getRefNumber',
//             method: 'POST',
//             data: {
//                 refNumber: Ref_No
//             },
//             success: function (response) {

//                 var container = $('#approvers-container');
//                 container.empty();

//                 if (response && response.length > 0) {
//                     var ar_id = response[0].ar_id;
//                     $('#Ar_IdCompletion').val(ar_id).prop('disabled', true);
//                     console.log("Response From Approver Server Id", ar_id);

//                     response.forEach(function (data, index) {
//                         container.append(generateApproverRow(index, data,true));
//                     });
//                 } else {
//                     container.append(generateApproverRow(0,{}));
//                 }
//             },
//             error: function (xhr, status, error) {
//                 console.error('Error:', xhr.responseText);
//             }
//         });
//     });

//     // Attach click event only once for the "Add Approver" button
//     $('#add-approver').on('click', function () {
//         var container = $('#approvers-container');
//         var index = container.children('.approver-row').length;
//         container.append(generateApproverRow(index,{}));
    
//     });

//     // Delegate event listener for delete buttons
//     $('#approvers-container').on('click', '.delete-approver', function () {
//         $(this).closest('.approver-row').remove();
//     });

// });

$(document).ready(function () {
    function generateApproverRow(index, data = {}, disabled = true) {
        const disableAttr = disabled ? 'disabled' : '';
        return `
            <div class="row approver-row mt-2">
                <div class="col-md-2">
                    <div class="form-group">
                        <label for="company_name_${index}" class="form-label mb-2">Company Name:</label>
                        <input type="text" class="form-control" id="company_name_${index}" value="${data.aaa_company || ''}" ${disableAttr} required >
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group">
                        <label for="approver_name_${index}" class="form-label mb-2">Approver Name:</label>
                        <input type="text" class="form-control" id="approver_name_${index}" value="${data.aaa_name || ''}" ${disableAttr} required>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group">
                        <label for="position_${index}" class="form-label mb-2">Position:</label>
                        <input type="text" class="form-control" id="position_${index}" value="${data.aaa_position || ''}" ${disableAttr} required>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="email_add_${index}" class="form-label mb-2">Email:</label>
                        <input type="text" class="form-control" id="email_add_${index}" value="${data.aaa_email || ''}" ${disableAttr} required>
                    </div>
                </div>
                <div class="col-md-2 mt-2 d-flex align-items-end justify-content-start">
                    <button type="button" class="btn btn-danger delete-approver" ${disableAttr}>Delete</button>
                </div>
            </div>
        `;
    }

    // Attach click event only once for the table rows
    $('#activity-accept-table tbody').on('click', 'tr', function () {
        var Ref_No = $(this).find('td:eq(2)').text();
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.ajax({
            url: '/tab-activity/getRefNumber',
            method: 'POST',
            data: {
                refNumber: Ref_No
            },
            success: function (response) {
                var container = $('#approvers-container');
                container.empty();

                if (response && response.length > 0) {
                    var ar_id = response[0].ar_id;
                    $('#Ar_IdCompletion').val(ar_id).prop('disabled', true);
                    console.log("Response From Approver Server Id", ar_id);

                    response.forEach(function (data, index) {
                        container.append(generateApproverRow(index, data, true));
                    });
                } else {
                    container.append(generateApproverRow(0, {}, true));
                }

                // Disable the add button initially
                $('#add-approver').prop('disabled', true);
            },
            error: function (xhr, status, error) {
                console.error('Error:', xhr.responseText);
            }
        });
    });

    // Attach click event only once for the "Add Approver" button
    $('#add-approver').on('click', function () {
        var container = $('#approvers-container');
        var index = container.children('.approver-row').length;
        container.append(generateApproverRow(index, {}, false));
    });

    // Delegate event listener for delete buttons
    $('#approvers-container').on('click', '.delete-approver', function () {
        $(this).closest('.approver-row').remove();
    });

    // Enable fields and buttons when Edit button is clicked
    $('#EditButton').on('click', function () {
        $('#approvers-container input').prop('disabled', false);
        $('#approvers-container button').prop('disabled', false);
        $('#add-approver').prop('disabled', false);
    });
});




////////////////////// Validation ////////////////////////////////

function validateFormData() {

    var requiredFields = [];


    // Reset all fields to remove previous error class
    $('input, select, textarea').removeClass('error');
    $('.select2-selection').removeClass('error');

    requiredFields.push(
        { element: $('#refno'), name: 'Reference Number' },

        { element: $('#company_name'), name: 'Company Name' },
        { element: $('#approver_name'), name: 'Approver Name' },
        { element: $('#position'), name: 'Position' },
        { element: $('#email_add'), name: 'Email' },
    );

    for (var i = 0; i < requiredFields.length; i++) {
        var field = requiredFields[i];
        var value = field.element.val();


        if (value === undefined || value === "" || (field.element.is("select") && !field.element.find("option:selected").val())) {
            alert(field.name + " is required.");
            if (field.element.hasClass('select2-hidden-accessible')) {
                field.element.next('.select2-container').find('.select2-selection').addClass('error'); // Add error class to Select2
            } else {
                field.element.addClass('error'); // Add error class to regular elements
            }

            return false;
        }

        if ((field.name === 'Reseller Contact' || field.name === 'End User Contact')) {
            if (!/^\+?\d+$/.test(value)) {
                alert(field.name + " should contain only numbers");
                field.element.addClass('error');
                return false;
            }

            if (!/^\+?\d{0,12}$/.test(value)) { // Check if it has more than 12 digits after optional "+"
                alert(field.name + " contains too many numbers.");
                field.element.addClass('error');
                return false;
            }
        }

        // Check if the field should only contain valid email addresses
        if (field.name === 'Email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) {
            alert(field.name + " should contain a valid email address.");
            field.element.addClass('error');
            return false;
        }
    }

    return true;
}

$(document).ready(function () {
    $("#SaveChanges").off("click").on("click", function () {

     
        $("#loading-overlay").show();

        function validateEmail(email) {
            var re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return re.test(email);
        }

        function getValidEmails(input) {
            return input.split(',')
                .map(email => email.trim())
                .filter(email => email !== '' && validateEmail(email));
        }

        // Capture the current time
        var currentTime = new Date().toLocaleTimeString('en-GB', { hour12: false });
        // Set the value of the hidden time input
        $('#time_completion').val(currentTime);

        var Ar_id = ($('#Ar_IdCompletion').val());

        var CreatedBy = ($('#created_by').val());
        var CreatedDate = ($('#date').val());
        var CreatedTime = ($('#time_completion').val());
        var CreatedDateTime = CreatedDate + ' ' + CreatedTime;

              // Collecting data from dynamic approver fields
              var Email = [];
              var Name = [];
              var ApproverCompanyName = [];
              var ApproverPosition = [];
      
              $('.approver-row').each(function () {
                  var company = $(this).find('input[id^="company_name"]').val();
                  var name = $(this).find('input[id^="approver_name"]').val();
                  var position = $(this).find('input[id^="position"]').val();
                  var email = $(this).find('input[id^="email_add"]').val();
                  var validEmails = getValidEmails(email);
      
                  if (company || name || position || validEmails.length > 0) {
                      ApproverCompanyName.push(company);
                      Name.push(name);
                      ApproverPosition.push(position);
                      Email.push(validEmails.join(', '));
                  }
              });

        console.log('Approver Email:',Email);
        console.log('Approver Name:',Name);
        console.log('Company Name:',ApproverCompanyName);
        console.log('Position:',ApproverPosition);
        console.log('Ar Id:',Ar_id);

        var StoreData = {
            Ar_id: Ar_id,
            Email: Email,
            Name: Name,
            ApproverCompanyName: ApproverCompanyName,
            ApproverPosition: ApproverPosition,
            CreatedBy: CreatedBy,
            CreatedDateTime: CreatedDateTime
        };

        $.ajax({
            type: 'POST',
            url: '/EmailTemplate/Act-Report-Email-Forward/EditforPendingActivityAcceptance',
            data: {
                StoreData: StoreData,
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            success: function (response) {
                if (response.success) {
                    alert('Successfully Created for Completion Acceptance');
                    $('#SentToClient').prop('disabled', false);
                    $("#loading-overlay").hide();
                } else {
                    console.log('Server response error:', response);
                    alert('Error when Created for Completion Acceptance');
                    // $('#SentToClient').hide();
                    $("#loading-overlay").hide();
                }
            },
            error: function (jqXHR, textStatus, errorThrown) {
                alert('An error occurred.');
                console.error('AJAX error:', textStatus, errorThrown);
                console.log('Response text:', jqXHR.responseText);
                $("#loading-overlay").hide();
            }
        });

    });
});



$(document).ready(function () {
    $("#SendtoClient").off("click").on("click", function () {

        $("#loading-overlay").show();

        function validateEmail(email) {
            var re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return re.test(email);
        }

        function getValidEmails(input) {
            return input.split(',')
                .map(email => email.trim())
                .filter(email => email !== '' && validateEmail(email));
        }

        var approval_refno = $('#refno').val();
        var Ar_id = ($('#Ar_IdCompletion').val());

        var Project_Name = $('#Proj_Name').val();
        var Reseller = $('#reseller').val();
        var Reseller_Contact = $('#reseller_contact').val();
        var ActivityDate = $('#activity_date').val();
        var EndUser = $('#end_user').val();
        var EndUser_Contact = $('#EU_Contact').val();
        var Activity_Details = $('#activity_details').val();

        var EngineerName = $('#engineer option:selected')
            .map(function () {
                return $(this).text().trim();
            })
            .get()
            .join(', ');


        var ActivityDone = $('#Act_Done').val();


        // Collecting data from dynamic approver fields
        var ApproverEmail = [];
        var ApproverName = [];
        var CompanyName = [];
        var Position = [];

        $('.approver-row').each(function () {
            var company = $(this).find('input[id^="company_name"]').val();
            var name = $(this).find('input[id^="approver_name"]').val();
            var position = $(this).find('input[id^="position"]').val();
            var email = $(this).find('input[id^="email_add"]').val();
            var validEmails = getValidEmails(email);

            if (company || name || position || validEmails.length > 0) {
                CompanyName.push(company);
                ApproverName.push(name);
                Position.push(position);
                ApproverEmail.push(validEmails.join(', '));
            }
        });

        // Storing data in sessionStorage
        var CompletionAcceptanceDataStore = {
            Project_Name, Reseller, Reseller_Contact, ActivityDate, EndUser, EndUser_Contact, Activity_Details,
            EngineerName, ActivityDone, ApproverEmail, ApproverName, CompanyName, Position, approval_refno,Ar_id
        };

        $.ajax({
            type: 'POST',
            url: '/EmailTemplate/Act-Report-Email-Forward/sendtoclient',
            data: {
                CompletionData: JSON.stringify(CompletionAcceptanceDataStore),
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            success: function (response) {
                if (response.success) {
                    alert('Email sent successfully.');
                    $("#loading-overlay").hide();
                } else {
                    console.log('Server response error:', response);
                    alert('Failed to send email.');
                    $("#loading-overlay").hide();
                }
            },
            error: function (jqXHR, textStatus, errorThrown) {
                alert('An error occurred.');
                console.error('AJAX error:', textStatus, errorThrown);
                console.log('Response text:', jqXHR.responseText);
                $("#loading-overlay").hide();
            }
        });
    });
});
