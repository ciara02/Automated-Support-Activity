function disableInputs() {
    
    // Disable text fields and dropdowns in modal body
    $('#projectSignOffModal .modal-body input[type="text"], #projectSignOffModal .modal-body input[type="button"], #projectSignOffModal .modal-body textarea, #projectSignOffModal .modal-body input[type="file"], #projectSignOffModal .modal-body input[type="date"], #projectSignOffModal .modal-body select').prop('disabled', true);
    }

function enableInputs() {
    // Enable text fields and dropdowns in modal body
    $('#projectSignOffModal .modal-body input[type="text"], #projectSignOffModal .modal-body input[type="button"], #projectSignOffModal .modal-body textarea, #projectSignOffModal .modal-body input[type="file"], #projectSignOffModal .modal-body input[type="date"], #projectSignOffModal .modal-body select').prop('disabled', false);
}

$(document).ready(function() {
    $('#implementation-datatable tbody').on('click', 'tr', function() {
        // Show the modal and disable inputs (assuming disableInputs function is defined)
        $('#projectSignOffModal').modal('show');
        disableInputs();
        
        // Get the status value from the clicked row's 15th cell (index 14)
        var status = $(this).find('td:eq(14)').text().trim();
        
        
        // Update the status text
        $('#statusText').text(status);
        
        
        // Remove previous classes and add the appropriate class based on status
        $('#statusVal').removeClass().addClass('status');

        switch(status) {
            case 'For Approval':
            case 'Draft':
                $('#statusVal').addClass('pending-status');
                break;
            case 'Approved':
                $('#statusVal').addClass('approved-status');
                break;
            case 'Disapproved':
                $('#statusVal').addClass('rejected-status');
                break;
            default:
                // Handle other statuses or do nothing
        }

        var data = $(this).data('created')
        var createdBy = data;
        $("#created_by").val(createdBy);

    });
});




