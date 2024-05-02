$(document).ready(function() {
    $('#implementation-datatable tbody').on('click', 'tr', function() {
        // Show the modal and disable inputs (assuming disableInputs function is defined)
        $('#implementation-modal').modal('show');
    });
});
