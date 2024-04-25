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
                            text: item.engineer // And display text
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
