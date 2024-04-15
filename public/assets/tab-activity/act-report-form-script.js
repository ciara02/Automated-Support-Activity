

$(document).ready(function () {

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
            var engineersDropdown = $('#Engineer');
            engineersDropdown.empty(); // Clear existing options
            engineerName.forEach(function(value) {
                engineersDropdown.append(new Option(value.trim(), value.trim(), true, true));
            });
            engineersDropdown.trigger('change'); // Update the Select2 dropdown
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
            var time_reported_dropdown = $('#time_reported');
            time_reported_dropdown.empty(); // Clear existing options
            reportedtime.forEach(function(value) {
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
            var time_exited_dropdown = $('#time_exited');
            time_exited_dropdown.empty(); // Clear existing options
            exitedtime.forEach(function(value) {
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
            activity_type.forEach(function(value) {
                act_type_dropdown.append(new Option(value.trim(), value.trim(), true, true));
            });
            act_type_dropdown.trigger('change'); // Update the Select2 dropdown
        }
        
    }

       ///////////////////////// Program //////////////////////////////
       function setProgram(clickedRow = null) {

        var act_type;
        if (clickedRow) {
            // If a row is clicked in the DataTable
            act_type = $(clickedRow).find('td').eq(12).text();
        } else {
            // Default to modal's context if no row is clicked
            act_type = $('#exampleModal').find('td').eq(12).text();
        }
    
        if (act_type) {
            var activity_type = act_type.split(',');
            var act_type_dropdown = $('#program');
            act_type_dropdown.empty(); // Clear existing options
            activity_type.forEach(function(value) {
                act_type_dropdown.append(new Option(value.trim(), value.trim(), true, true));
            });
            act_type_dropdown.trigger('change'); // Update the Select2 dropdown
        }
        
    }

    // Initialize the DataTable
    $('#datatable1').DataTable();

    // Row click event
    $('#datatable1 tbody').on('click', 'tr', function () {
        var category = $(this).find('td').eq(5).text();
        var status = $(this).find('td').eq(11).text();
   
        var date = $(this).find('td').eq(0).text();
        var referenceNumber = $(this).find('td').eq(1).text();
        var act_details = $(this).find('td').eq(8).text();
        var reseller = $(this).find('td').eq(9).text();
        var Venue = $(this).find('td').eq(10).text();
        // var Program = $(this).find('td').eq(12).text();
      
        $('#report_category .report').text(category);
        $('#report_status .status').text(status); 
        $('#act_date').val(date);
        $('#Ref_No').val(referenceNumber);
        $('#Activity_details').val(act_details)
        $('#Reseller').val(reseller)
        $('#venue').val(Venue)
        // $('#program').val(Program)
        
        /////////////////////////Auto-Populate ProductLine Dropdown//////////////////////////////

        var prodLineValue = $(this).find('td').eq(7).text().trim();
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
      
        ///////////////////////// Auto-Populate Callout Dropdown Functions //////////////////////////////

        setEngineerName(this);
        setTimeReported(this);
        setTimeExited(this);
        setActivityType(this);
        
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
        if ((category === 'Skills Development' || category === 'Others') && (status === 'Pending' || status === 'Cancelled' || status === 'Activity Report being created' || status === 'Completed')) {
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

// ////////////////// Dynamic Activity Type Dropdown /////////////////////////

$(document).ready(function () {
    $('#exampleModal').on('shown.bs.modal', function () {
        const category = $('#report_category .report').text().replace(/\//g, '_');

        $('#Activity_Type').select2({
            width: '60%',
            dropdownParent: $('#exampleModal .modal-content'),
            multiple: true,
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
    });
});


$(document).ready(function () {
    $('#exampleModal').on('shown.bs.modal', function () {
        const category = document.querySelector('#report_category .report').textContent;
        const programSelect = document.getElementById('program');

        // Clear existing options
        programSelect.innerHTML = '<option selected disabled value="">Choose</option>';

        // Define options based on category
        if (category === 'iSupport Services' || category === 'Support Request' || category === 'Client Calls' || category === 'Supporting Activity' || category === 'Skills Development') {
            programSelect.innerHTML += `
                <option value="2">VSTECS Experience Center</option>
                <option value="4">None</option>
            `;
        } 
        else if (category === 'Internal Enablement') {
            programSelect.innerHTML += `
                <option value="2">VSTECS Experience Center</option>
                <option value="3">PKOC/MSLC</option>
                <option value="4">None</option>
            `;
        }
        else if (category === 'Partner Enablement/Recruitment') {
            programSelect.innerHTML += `
                <option value="1">sTraCert</option>
                <option value="2">VSTECS Experience Center</option>
                <option value="4">None</option>
            `;
        }
        else if (category === 'Others') {
            programSelect.innerHTML += `
                <option value="4">None</option>
            `;
        }
    });
});











