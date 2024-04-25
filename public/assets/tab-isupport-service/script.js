$(document).ready(function () {
    // IMPLEMENTATION's DATATABLE
    var table = $('#implementation-datatable').DataTable({
        dom: 'Bfrtip',
        buttons: [{
            text: '<span>Excel</span>',
            extend: 'excel',
            className: 'btn btn-success'
        },

        ],
        responsive: true,
        deferRender: true,
        scrollX: true,
        scrollCollapse: true,
        fixedColumns: true
    });

    //Highlight clicked row
	$('#implementation-datatable td').on('click', function() {
            
		// Remove previous highlight class
		$(this).closest('table').find('tr.highlight').removeClass('highlight');
		
		// add highlight to the parent tr of the clicked td
		$(this).parent('tr').addClass("highlight");
	});
    
    $(document).ready(function () {
        $('#engineers').select2({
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
                                id: item.engineer, // Use the engineer's name as the id
                                text: item.engineer, // And display text
                                email: item.email, // Add the engineer's email
                                created_date: item.created_date // Add the engineer's creation date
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
    
        // Event listener for changes in the selected team members
        $('#engineers').on('change', function (e) {
            var selectedEngineers = $(this).select2('data');
            var emails = selectedEngineers.map(function (engineer) {
                return engineer.email; // Extract the email of each selected engineer
            }).join(', ');
        
            // Extract the creation date of the first selected engineer
            var creationDate = selectedEngineers.length > 0 ? selectedEngineers[0].created_date : '';
        
            $('#tm_email').val(emails); // Set the value of the hidden input for emails
            $('#created_dateTM').val(creationDate); // Set the value of the hidden input for creation date
        });
        
    });
    
    
    

  $(document).ready(function () {
    $('#projectManager').select2({
        width: '100%',
        multiple: false,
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
                            email: item.email // Add the engineer's email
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

    // Event listener for changes in the selected project manager
    $('#projectManager').on('select2:select', function (e) {
        var selectedManager = e.params.data;
        $('#pm_email').val(selectedManager.email); // Set the value of the hidden input to the selected manager's email
    });
});



  $(document).ready(function () {
    $('#projectCode').select2({
        width: '100%',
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
});

$(document).ready(function () {
    $('#businessUnit').select2({
        width: '100%',
        ajax: {
            url: '/tab-isupport-service/getBusinessUnit',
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
                        results: response.data.map(function (businessUnit) {
                            return {
                                id: businessUnit.flex_value,
                                text: businessUnit.flex_value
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
});




$(document).ready(function () {
    $('#productLine').select2({
        width: '100%',
        multiple: false,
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

    $('#productLine').on('change', function() {
    updateProductLine();
    });

    //for passing data of productline and productCode
    function updateProductLine() {
    var selectedProductLines = $('#productLine').select2('data');
    var productLineDescriptions = selectedProductLines.map(function(productLine) {
        return productLine.text; // Retrieve the description instead of the value
    }).join(', ');
    $('#iSupport_product').val(productLineDescriptions);
    }
});




$(document).ready(function() {
    $('#projectType').select2({
        width: '100%',
    });
    $('#serviceCategory').select2({
        width: '100%',
    });
  });

  $(function(){
    // Bind the calculate function to the input event of projectMandays and projectAmountGross
    $('#projectMandays, #projectAmountGross').on('input', calculate);
    // Bind the calculate function to the input event of cashAdvance
    $('#cashAdvance').on('input', calculate);

    function calculate() {
        var pMandays = parseInt($('#projectMandays').val()) || 0;
        var pGross = parseInt($('#projectAmountGross').val()) || 0;
        var pCash = parseInt($('#cashAdvance').val()) || 0;

        var pNet = pGross - pCash;
        
        // Check if pMandays is not zero before performing the division
        var pMcost = (pMandays !== 0) ? pNet / pMandays : 0;

        // Update the corresponding input fields with the calculated values
        $('#projectAmountNet').val(pNet);
        $('#perMondayCost').val(pMcost);
    }
});
});

$(document).ready(function() {
    // Function to disable dateFrom if StartDate is empty
    function disableDateTo() {
        var startDate = $("#dateFrom").val();
        if (startDate === "") {
            $("#dateTo").prop("disabled", true);
            $("#dateTo").val("");
        } else {
            $("#dateTo").prop("disabled", false);
        }
    }
    // Call the function initially
    disableDateTo();

    // Event listener for changes in StartDate
    $("#dateFrom").change(function() {
        disableDateTo();
    });

    // Event listener for changes in EndDate
    $("#dateTo").change(function() {
        // Date Restriction
        var dateFrom = new Date($("#dateFrom").val());
        var dateTo = new Date($("#dateTo").val());

        // Check if dateFrom is greater than dateTo
        if (dateFrom > dateTo) {
           
            alert("End date cannot be less than start date.");
            $("#dateTo").val("");
        } 
    });
});

document.addEventListener('DOMContentLoaded', function() {
    // Attach an event listener to the Filter button
    document.getElementById('filter_button').addEventListener('click', function() {
        // Retrieve the values of startDate, endDate, and engineername
        var startDate = document.getElementById('dateFrom').value;
        var endDate = document.getElementById('dateTo').value;
        var engineerName = document.getElementById('engineers').value;

        if (startDate === '' && endDate === '' && engineerName === '') {
            alert('Please provide Start Date, End Date, or Engineer Name');
            event.preventDefault();
        } else if (startDate !== '' && endDate === '') {
            alert('Please provide End Date');
            event.preventDefault();
        } else if (startDate === '' && endDate !== '') {
            alert('Please provide Start Date');
            event.preventDefault();
        }
    });   
});
