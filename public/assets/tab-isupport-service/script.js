$(document).ready(function () {
    // IMPLEMENTATION's DATATABLE
    var table = $('#implementation-datatable').DataTable({
        dom: 'Bfrtip',
        responsive: true,
        deferRender: true,
        scrollX: true,
        order: [[0, 'ASC']],
        scrollCollapse: true,
        fixedColumns: true,
        
     buttons: [
        {
            extend: 'print',
            text: '<i class="bi bi-printer"></i> Print',
            className: 'buttons-print btn btn-success',
            title: function () {
                var currentDate = new Date();
                var formattedDate = currentDate.toISOString().split('T')[0]; // Format as YYYY-MM-DD
                return 'ASA Activity Report - ' + formattedDate;
            },
            // customize function for print options
        },
        {
            extend: 'excel',
            text: '<i class="bi bi-file-earmark-excel"></i> Excel',
            className: 'buttons-excel btn btn-primary',
            filename: function () {
                var currentDate = new Date();
                var formattedDate = currentDate.toISOString().split('T')[0]; // Format as YYYY-MM-DD
                return 'ASA Activity Report- ' + formattedDate;
            }
        }
    ],
    initComplete: function() {
        // Move buttons to the container
        $('#printButtonContainer').html($('.dt-buttons'));

        // Adjust buttons style and size to match Bootstrap's success and primary buttons
        $('.buttons-print, .buttons-excel').each(function() {
            $(this).removeClass('dt-button')
                   .addClass('btn')
                   .css({
                       'padding': '0.375rem 0.75rem',
                       'font-size': '1rem',
                       'border-radius': '.25rem'
                   });
        });
    }
    });


    //Highlight clicked row
    $('#implementation-datatable td').on('click', function () {

        // Remove previous highlight class
        $(this).closest('table').find('tr.highlight').removeClass('highlight');

        // add highlight to the parent tr of the clicked td
        $(this).parent('tr').addClass("highlight");
    });

    $(document).ready(function () {
        $('#engineer').select2({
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
                                text: item.engineer // And display text
                            };
                        }).sort(function (a, b) {
                            // Compare the engineer names (text) to sort them alphabetically
                            return a.text.localeCompare(b.text);
                        })
                    };
                }
            }
        });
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
                        }).sort(function (a, b) {
                            // Compare the engineer names (text) to sort them alphabetically
                            return a.text.localeCompare(b.text);
                        })
                    };
                }
            },
            templateResult: function (data) {
                if (!data.email) {
                    return data.text;
                }
                return $('<span>' + data.text + ' (' + data.email + ')</span>');
            },
            escapeMarkup: function (markup) {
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
                        }).sort(function (a, b) {
                            // Compare the engineer names (text) to sort them alphabetically
                            return a.text.localeCompare(b.text);
                        })
                    };
                }
            },
            templateResult: function (data) {
                if (!data.email) {
                    return data.text;
                }
                return $('<span>' + data.text + ' (' + data.email + ')</span>');
            },
            escapeMarkup: function (markup) {
                return markup;
            }
        });

        // Event listener for changes in the selected project manager
        $('#projectManager').on('select2:select', function (e) {
            var selectedManager = e.params.data;
            $('#pm_email').val(selectedManager.email); // Set the value of the hidden input to the selected manager's email
        });

        //    Append Excel button to the button container
        var excelButton = table.buttons().container().appendTo($('#excelButton'))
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

        $('#productLine').on('change', function () {
            updateProductLine();
        });

        //for passing data of productline and productCode
        function updateProductLine() {
            var selectedProductLines = $('#productLine').select2('data');
            var productLineDescriptions = selectedProductLines.map(function (productLine) {
                return productLine.text; // Retrieve the description instead of the value
            }).join(', ');
            $('#iSupport_product').val(productLineDescriptions);
        }
    });




    $(document).ready(function () {
        $('#projectType').select2({
            width: '100%',
        });
        $('#serviceCategory').select2({
            width: '100%',
        });
    });

    $(function () {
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

$(document).ready(function () {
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
    $("#dateFrom").change(function () {
        disableDateTo();
    });

    // Event listener for changes in EndDate
    $("#dateTo").change(function () {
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

document.addEventListener('DOMContentLoaded', function () {
    // Attach an event listener to the Filter button
    document.getElementById('filter_button').addEventListener('click', function () {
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
document.addEventListener('DOMContentLoaded', function () {
    var submitBtn = document.getElementById('save');

    submitBtn.addEventListener('click', function (event) {
        event.preventDefault();

        // Reset all indicators before validation
        resetIndicators();

        var projCodeSelect = document.getElementById('projectCode');
        if (!projCodeSelect.value) {
            alert('Please select a Project Code.');
            scrollToElement(projCodeSelect);
            addIndicator(projCodeSelect);
            return;
        }

        var projectNameSelect = document.getElementById('projectName');
        if (!projectNameSelect.value) {
            alert('Please fill out the Project Name field.');
            scrollToElement(projectNameSelect);
            addIndicator(projectNameSelect);
            return;
        }

        var serviceCategory = document.getElementById('serviceCategory');
        if (!serviceCategory.value) {
            alert('Please select a Service Category.');
            scrollToElement(serviceCategory);
            addIndicator(serviceCategory);
            return;
        }

        var projectManager = document.getElementById('projectManager');
        if (!projectManager.value) {
            alert('Please select a Project Manager.');
            scrollToElement(projectManager);
            addIndicator(projectManager);
            return;
        }

        var projectMandays = document.getElementById('projectMandays');
        if (!projectMandays.value) {
            alert('Please fill out the Project Manday/s field.');
            scrollToElement(projectMandays);
            addIndicator(projectMandays);
            return;
        }

        var projectAmountGross = document.getElementById('projectAmountGross');
        if (!projectAmountGross.value) {
            alert('Please select a Project Manager.');
            scrollToElement(projectAmountGross);
            addIndicator(projectAmountGross);
            return;
        }

        var poNumber = document.getElementById('poNumber');
        if (!poNumber.value) {
            alert('Please fill out the PO # field.');
            scrollToElement(poNumber);
            addIndicator(poNumber);
            return;
        }

        var soNumber = document.getElementById('soNumber');
        if (!soNumber.value) {
            alert('Please fill out the SO # field.');
            scrollToElement(soNumber);
            addIndicator(soNumber);
            return;
        }
        // If all fields are valid, allow form submission
        document.getElementById('projectCreate').submit();
    });

    function scrollToElement(element) {
        // Calculate the offset of the element relative to the viewport
        var elementRect = element.getBoundingClientRect();
        var absoluteElementTop = elementRect.top + window.pageYOffset;

        // Calculate the amount of scrolling needed to bring the element into view
        var middle = absoluteElementTop - (window.innerHeight / 2);

        // Scroll to the calculated position with smooth animation
        window.scrollTo({
            top: middle,
            behavior: 'smooth'
        });
    }

    // Function to add the indicator to the input element
    function addIndicator(inputElement) {
        inputElement.style.border = '1px solid #e54141';
        inputElement.style.padding = '4px'; // Adjust the padding as needed
        inputElement.style.boxShadow = '0 0 3px red'; // Glow effect, adjust as needed
        // Check if the input element is a select element
        if (inputElement.tagName.toLowerCase() === 'select') {
            // Add red border, padding, and glow effect to the select element
            inputElement.style.border = '1px solid #e54141'; // Example border color for select
            inputElement.style.padding = '5px'; // Example padding for select
            inputElement.style.boxShadow = '0 0 2px red'; // Example glow effect for select

            // Add styles to the Select2 dropdown
            var select2Container = $(inputElement).siblings('.select2-container');
            select2Container.find('.select2-selection').css({
                'border': '1px solid #e54141', // Example border color for Select2 dropdown
                'padding': '5px', // Example padding for Select2 dropdown
                'box-shadow': '0 0 2px red' // Example glow effect for Select2 dropdown
            });
        }
    }

    // Function to remove the indicator from the input element
    function removeIndicator(inputElement) {
        // Remove the border, padding, and glow effect from the input field
        inputElement.style.border = '';
        inputElement.style.padding = '';
        inputElement.style.boxShadow = '';

        // Check if the input element is a select element
        if (inputElement.tagName.toLowerCase() === 'select') {
            // Remove styles from the Select2 dropdown
            var select2Container = $(inputElement).siblings('.select2-container');
            select2Container.find('.select2-selection').css({
                'border': '', // Reset border
                'padding': '', // Reset padding
                'box-shadow': '' // Reset glow effect
            });
        }
    }

    $('#projectCode, #projectManager').on('select2:select select2:unselect', function () {
        var selectedOptions = $(this).val();
        if (selectedOptions !== null && selectedOptions.length > 0) {
            // If options are selected, remove the indicator
            removeIndicator(this);
        } else {
            // If no options are selected or the input is null, add the indicator
            addIndicator(this);
        }
    });

    // Get all form inputs (including Select2 elements)
    var formInputs = document.querySelectorAll('input, select');

    // Iterate over each input element
    formInputs.forEach(function (input) {
        // For regular input elements, listen for the input event
        input.addEventListener('input', function () {
            // Check if the value is not empty
            if (input.value.trim() !== '') {
                // If the field is not empty, remove the indicator
                removeIndicator(input);
            }
        });
    });

    // Function to reset all indicators
    function resetIndicators() {
        var inputs = document.querySelectorAll('input, select');
        inputs.forEach(function (input) {
            input.style.border = '';
            input.style.padding = '';
            input.style.boxShadow = '';

            // Check if the input element is a select element
            if (input.tagName.toLowerCase() === 'select') {
                // Remove styles from the Select2 dropdown
                var select2Container = $(input).siblings('.select2-container');
                select2Container.find('.select2-selection').css({
                    'border': '', // Reset border
                    'padding': '', // Reset padding
                    'box-shadow': '' // Reset glow effect
                });
            }
        });
    }
});

