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

////////////////////////// Select2 Engineer //////////////////////////////////

$(document).ready(function () {
    $('#exampleModal').on('shown.bs.modal', function () {
        $('#Engineer').select2({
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
            multiple: true,
            ajax: {
                url: '/tab-activity/create-activity/getTime',
                dataType: 'json',
                data: function (params) {
                    return {
                        term: params.term, // Pass the search term to the server
                    };
                },
                processResults: function (data) {
                    // Log the success data to console
                    console.log("Success Data:", data);

                    // Check if id or text properties are objects
                    return {
                        results: $.map(data.data, function (item) {
                            // If id or text is an object, access a specific property
                            var id = typeof item.id === 'object' ? item.id.propertyName : item.id;
                            var text = typeof item.text === 'object' ? item.text.propertyName : item.text;
                            return {
                                id: id,
                                text: text
                            };
                        })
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
            multiple: true,
            ajax: {
                url: '/tab-activity/create-activity/getTime',
                dataType: 'json',
                data: function (params) {
                    return {
                        term: params.term, // Pass the search term to the server
                    };
                },
                processResults: function (data) {
                    // Log the success data to console
                    console.log("Success Data:", data);

                    // Check if id or text properties are objects
                    return {
                        results: $.map(data.data, function (item) {
                            // If id or text is an object, access a specific property
                            var id = typeof item.id === 'object' ? item.id.propertyName : item.id;
                            var text = typeof item.text === 'object' ? item.text.propertyName : item.text;
                            return {
                                id: id,
                                text: text
                            };
                        })
                    };
                }
            }
        });
    });
});





