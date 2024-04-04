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

