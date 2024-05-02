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
           
            $('#projectSignOffModal').modal('show');
            disableInputs();
        });
    });


