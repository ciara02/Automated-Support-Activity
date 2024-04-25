var originalReferenceNumber;

// Store the original reference number when the modal is opened
$('#exampleModal').on('show.bs.modal', function () {
    originalReferenceNumber = $('#reference_no .reference_no').text();
});

$('#exampleModal').on('hidden.bs.modal', function () {
    $('#reference_no .reference_no').text(originalReferenceNumber);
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

////////////////////////// Select2 Time Exited //////////////////////////////////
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
        });
    });
});

////////////////////////// Select2 Time Expected //////////////////////////////////

$(document).ready(function () {
    $('#exampleModal').on('shown.bs.modal', function () {
        // Initialize Select2 for the engineers dropdown
        $('#time_expected').select2({
            width: '60%',
            multiple: true,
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

    });


    // Edit button click event
    $('#cloneButton').click(function () {
        // Toggle the disabled attribute of input fields
        toggleInputs(false); // Enable inputs
        cloneButton(true); // Show clone, save and cancel buttons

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
            },
            error: function (xhr, status, error) {

                console.error('AJAX error:', status, error);
            }
        });

    });

    // Save button click event
    $('#saveButton').click(function () {
        // Add logic to save the form data
        // After saving, you may want to disable input fields and hide save and cancel buttons
        toggleInputs(true); // Disable inputs
        toggleButtons(false); // Show forward and clone buttons
    });

    // Cancel button click event
    $('#cancelButton').click(function () {

        toggleInputs(true); // Disable inputs
        toggleButtons(false); // Show forward and clone buttons

   // Revert back to the original reference number
    $('#reference_no .reference_no').text(originalReferenceNumber);
    });


});








