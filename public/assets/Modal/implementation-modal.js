$(document).ready(function() {
    $('#implementation-datatable tbody').on('click', 'tr', function() {
        // Show the modal and disable inputs (assuming disableInputs function is defined)
        $('#implementation-modal').modal('show');
    });

  
});

$(document).ready(function() {
  $('#implementation-modal').on('shown.bs.modal', function () {

    $('#projectManager').select2({
        width: '100%',
        multiple: false,
         dropdownParent: $('#implementation-modal .modal-content'),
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
                            id: item.engineer, // Use the engineer's name as the id
                            text: item.engineer, // And display text
                        };
                    }).sort(function(a, b) {
                        // Compare the engineer names (text) to sort them alphabetically
                        return a.text.localeCompare(b.text);
                    })
                };
            }
        },
        templateResult: function(data) {
            if (!data.email) {
                return data.text;
            }
            return $('<span>' + data.text + ' (' + data.email + ')</span>');
        },
        escapeMarkup: function(markup) {
            return markup;
        }
    });

        $('#projectCode').select2({
            width: '100%',
            dropdownParent: $('#implementation-modal .modal-content'),
            ajax: {
                url: '/tab-isupport-service/getProjectCode',
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    return {
                        term: params.term
                    };
                },
                processResults: function (response) {
                    if (response && response.data) {
                        return {
                            results: response.data.map(function (projectCode) {
                                return {
                                    id: projectCode,
                                    text: projectCode
                                };
                            })
                        };
                    } else {
                        console.error('Invalid response format:', response);
                        return { results: [] };
                    }
                },
                error: function (xhr, status, error) {
                    console.error('Error fetching project codes:', error);
                }
            }
        });

        $('#projectType').select2({
            width: '100%',
            dropdownParent: $('#implementation-modal .modal-content'),
        });
        $('#serviceCategory').select2({
            width: '100%',
            dropdownParent: $('#implementation-modal .modal-content'),
        });
  });

    


    // Event listener for changes in the selected project manager
    $('#projectManagerImp').on('select2:select', function (e) {
        var selectedManager = e.params.data;
        $('#pm_email').val(selectedManager.email); // Set the value of the hidden input to the selected manager's email
    });

    
});