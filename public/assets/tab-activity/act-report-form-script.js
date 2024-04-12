$(document).ready(function() {
    // Initialize the DataTable
    $('#datatable1').DataTable();

    // Row click event
    $('#datatable1 tbody').on('click', 'tr', function() {
        var category = $(this).find('td').eq(5).text();
        var status = $(this).find('td').eq(11).text();

        var referenceNumber = $(this).find('td').eq(1).text();

        // Set the reference number in the modal's input field
        $('#report_category .report').text(category);
        $('#report_status .status').text(status);


        $('#Ref_No').val(referenceNumber);
       

        $('#exampleModal').modal('show');
    });
});
////////////////////////// Show/Hide Forms //////////////////////////////////

document.addEventListener('DOMContentLoaded', function() {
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

         ///////////////////////////// iSupport Services //////////////////////////

         if (category === 'iSupport Services' && status === 'Pending') {
            document.getElementById('quick_addActivity1').style.display = '';
            document.getElementById('Contract_Details').style.display = '';
            document.getElementById('Act_summary_report').style.display = '';
        }
        if (category === 'iSupport Services' && (status === 'Cancelled' || status === 'Activity Report being created' || status === 'Completed')) {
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

         ///////////////////////////// Client Calls //////////////////////////

         if (category === 'Client Calls' && status === 'Pending') {
            document.getElementById('quick_addActivity1').style.display = '';
            document.getElementById('Contract_Details').style.display = '';
            document.getElementById('Act_summary_report').style.display = '';
        }

        if (category === 'Client Calls' && (status === 'Cancelled' || status === 'Activity Report being created' || status === 'Completed')) {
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

          ///////////////////////////// Partner Enablement/Recruitment //////////////////////////

         if (category === 'Partner Enablement/Recruitment' && status === 'Pending') {
            document.getElementById('quick_addActivity1').style.display = '';
            document.getElementById('Contract_Details').style.display = '';
            document.getElementById('Act_summary_report').style.display = '';
        }

        if (category === 'Partner Enablement/Recruitment' && (status === 'Cancelled' || status === 'Activity Report being created' || status === 'Completed')) {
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

         ///////////////////////////// Supporting Activity //////////////////////////
         if (category === 'Supporting Activity' && status === 'Pending') {
            document.getElementById('quick_addActivity1').style.display = '';
            document.getElementById('Contract_Details').style.display = '';
            document.getElementById('Act_summary_report').style.display = '';
        }
        if (category === 'Supporting Activity' && (status === 'Cancelled' || status === 'Activity Report being created' || status === 'Completed')) {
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
    $('#exampleModal').on('show.bs.modal', function() {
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



