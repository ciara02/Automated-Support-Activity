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
            $('#SaveChanges, #Cancel').show();
            $('#EditButton').hide();
        } else {
            $('#SaveChanges, #Cancel').hide();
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

        toggleInputs(false); // Enable inputs
        toggleButtons(true);
    });

    // Cancel button click event
    $('#Cancel').click(function () {
        toggleInputs(true); // Disable inputs
        toggleButtons(false); // Show forward and clone buttons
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
$(document).ready(function () {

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

                // Checking if response contains expected data
                if (response.activity_acceptance && response.activity_acceptance.approver) {
                    // Get the approver 
                    let companyName = response.activity_acceptance.approver.aaa_company;
                    let approverName = response.activity_acceptance.approver.aaa_name;
                    let positionName = response.activity_acceptance.approver.aaa_position;
                    let emailName = response.activity_acceptance.approver.aaa_email;

                    $('#company_name').val(companyName);
                    $('#approver_name').val(approverName);
                    $('#position').val(positionName);
                    $('#email_add').val(emailName);
                }

            },
            error: function (xhr, status, error) {
                console.error('Error:', xhr.responseText);
            }
        });
    });
});