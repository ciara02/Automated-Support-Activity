

$(document).ready(function () {
    // Initialize the DataTable
    $('#datatable1').DataTable();

    // Row click event
    $('#datatable1 tbody').on('click', 'tr', function () {
        var category = $(this).find('td').eq(5).text();
        var status = $(this).find('td').eq(11).text();
        // var productline = $(this).find('td').eq(7).text();
     
        var referenceNumber = $(this).find('td').eq(1).text();

        var date = $(this).find('td').eq(0).text();
    
        // Set the reference number in the modal's input field
        $('#report_category .report').text(category);
        $('#report_status .status').text(status); 


        $('#Ref_No').val(referenceNumber);
        $('#act_date').val(date);

        /////////////////////////Auto-Populate ProductLine Dropdown//////////////////////////////

        var prodLineValue = $(this).find('td').eq(7).text();
        var prodLineDropdown = $('#product_line');
        
        // Remove existing options (if any)
        prodLineDropdown.empty();
        
        // Split the fetched value into an array of individual values
        var prodLineValues = prodLineValue.split(',');
        console.log("prodLineValues:", prodLineValues);
        // Add options for each value
        prodLineValues.forEach(function(value) {
            prodLineDropdown.append(new Option(value.trim(), value.trim(), true, true));
        });
        
        // Trigger change event to update Select2 dropdown
        prodLineDropdown.trigger('change');
        $("#product_line").val(prodLineValues);
      
       
        //////////////////////////////////// Get Project Name and Type ////////////////////////
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        // Send AJAX request to the controller
        $.ajax({
            url: '/tab-activity/index/getProjName',  // update this URL as per your route
            type: 'GET',
            data: { refNo: referenceNumber },
            success: function (response) {
                console.log('Response from server: ', response);
                // Set the project name in the modal
                $('#project .proj_name').text(response.projectName);

                // Set the project type name in the span with class 'proj_type' within the 'p' tag having ID 'project_type'
                $('#project_type .proj_type').text(response.projectTypeName);
            },
            error: function (xhr, status, error) {
                console.error('AJAX error:', status, error);
            }
        });

        $('#exampleModal').modal('show');
    });
});

////////////////////////// Show/Hide Forms //////////////////////////////////

document.addEventListener('DOMContentLoaded', function () {
    // Define a function to check conditions and toggle visibility of cards
    function checkConditionsAndToggleVisibility() {
        // Retrieve the text content from the span elements
        const category = document.querySelector('#report_category .report').textContent;
        const status = document.querySelector('#report_status .status').textContent;
        const attachmentSection = document.getElementById('Attachment');

        // Hide all cards first
        document.querySelectorAll('.modal-body .card').forEach(card => card.style.display = 'none');
        attachmentSection.style.display = 'none';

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
        if (category === 'Skills Development' && (status === 'Pending' || status === 'Cancelled' || status === 'Activity Report being created' || status === 'Completed')) {
            document.getElementById('quick_addActivity1').style.display = '';
            document.getElementById('Act_summary_report').style.display = '';
            attachmentSection.style.display = '';
        }

        ///////////////////////////// Others //////////////////////////
        if (category === 'Others' && (status === 'Pending' || status === 'Cancelled' || status === 'Activity Report being created' || status === 'Completed')) {
            document.getElementById('quick_addActivity1').style.display = '';
            document.getElementById('Act_summary_report').style.display = '';
            attachmentSection.style.display = '';

        }
    }

    // Attach a handler to the modal's show event to check the conditions
    $('#exampleModal').on('show.bs.modal', function () {
        checkConditionsAndToggleVisibility();
    });
});


////////////////////////// Participant and Position Cloning //////////////////////////////////
$(document).ready(function () {
    $(".card-body").on("click", ".add-new-field", function () {
        var newFields = $(".cloned-new-fields:first").clone();

        // Show the "Remove" button and hide the "Add" button in the new clone
        newFields.find('.remove-new-field').show();
        newFields.find('.add-new-field').show();

        // Append the new clone to the container
        $(this).closest('.card-body').append(newFields);
    });

    $(".card-body").on("click", ".remove-new-field", function () {
        $(this).closest('.cloned-new-fields').remove();
    });
});

////////////////////////// Action Plan / Recommendation Cloning//////////////////////////////////

$(document).ready(function () {
    // Add new action plan/recommendation field
    $(".card-body").on("click", ".add-field", function () {
        var clonefields = $(".cloned-action-plan-recommendation:first").clone();
        clonefields.find('input').val(''); // Reset input values
        $(this).closest('.cloned-action-plan-recommendation').after(clonefields);
        clonefields.find('.remove-field').show(); // Show the remove button in the new clone
    });

    // Remove action plan/recommendation field
    $(".card-body").on("click", ".remove-field", function () {
        $(this).closest('.cloned-action-plan-recommendation').remove();
    });

    // Initially hide the "Remove" button in the template
    $(".cloned-action-plan-recommendation:first .remove-field").hide();
});


////////////////////////// Select2 Productline //////////////////////////////////

$(document).ready(function () {
    $('#exampleModal').on('shown.bs.modal', function () {
    $('#product_line').select2({
        width: '100%',
        dropdownParent: $('#exampleModal .modal-content'),
        multiple: true,
        ajax: {
            url: '/tab-experience-center/productLine/getProductline', // URL to your Laravel route that handles product line search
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
                                id: getProductline.flex_value_id, // Assuming 'flex_value_id' is the id
                                text: getProductline.description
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
});
});









