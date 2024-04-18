
  $(document).ready(function () {
    $('#engineername').select2({
        width: '100%',
        multiple: true,
        tags: true,
        ajax: {
            url: '/ldap',
            dataType: 'json',
            delay: 50,
            data: function (params) {
                return {
                    search: params.term // Search term
                };
            },
            processResults: function (data) {
                return {
                    results: $.map(data, function (item) { 
                        return {
                            id: item.engineer, 
                            text: item.engineer 
                        };
                    }).sort(function(a, b) {
                        // Compare the engineer names (text) to sort them alphabetically
                        return a.text.localeCompare(b.text);
                    })
                };
            }
        }
    });
});


$(document).ready(function () {
    $('#add_quick_activity').on('shown.bs.modal', function () {
        $('#quick_engineer').select2({
            width: '100%',
            dropdownParent: $('#add_quick_activity .modal-content'),
            multiple:true,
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

$(document).ready(function () {
$('#add_quick_activity').on('shown.bs.modal', function () {
    $('#quick_product_line_select').select2({
        width: '100%',
        multiple: true,
        dropdownParent: $('#add_quick_activity .modal-content'),
        ajax: {
            url: '/tab-experience-center/productLine/getProductline',
            dataType: 'json',
            delay: 250,
            data: function (params) {
                return {
                    term: params.term
                };
            },
            processResults: function (response) {
                if (Array.isArray(response.data)) {
                    return {
                        results: response.data.map(function (getProductline) {
                            return {
                                id: getProductline.flex_value_id,
                                text: getProductline.description,
                                code: getProductline.flex_value // Store the product code in a 'code' attribute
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


function enableActivityTypeSelect() {
    $('#Act_Report_Activity_Type').prop('disabled', false);
}
function disableActivityTypeSelect() {
    $('#Act_Report_Activity_Type').prop('disabled', true);
}


$(document).ready(function() {
    $('#add_quick_activity').on('shown.bs.modal', function () {
        $('#reportDropdown').change(function() {
            var category = $(this).val();
  
            $('#Act_Report_Activity_Type').select2({
                width: '100%',
                dropdownParent: $('#add_quick_activity .modal-content'),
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

            // Check if category value is not equal to 1
            if (category !== "1") {
                enableActivityTypeSelect();
            }else{
                disableActivityTypeSelect();
            }
            $('#Act_Report_Activity_Type').val(null).trigger('change');
        });
    });
});

$(document).ready(function () {
 $('#add_quick_activity').on('shown.bs.modal', function () {
    // Initialize Select2 for the engineers dropdown
    $('.quick_get_time').select2({
        width: '100%',
        dropdownParent: $('#add_quick_activity .modal-content'),
        // minimumInputLength: 1, // Minimum characters to start searching
        ajax: {
            url: '/tab-activity/create-activity/getTime',
            dataType: 'json',
            // delay: 250, // Delay in milliseconds before making the request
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
        },
  
    });
 });
});