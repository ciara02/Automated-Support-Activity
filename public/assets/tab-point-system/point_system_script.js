////////////////// Point System /////////////////////////////////////////////////////

/////////////////////////////////// Data Table ////////////////////
$(document).ready( function () {
   var table= $('#meritdemeritTable').DataTable({
    dom: 'Bfrtip',
        buttons: [{
            text: '<i class="bi bi-download"></i> Excel',
            extend: 'excel',
            className: 'btn btn-secondary .merit-demerit-table-btn',
            filename: function(){
                var currentDate = new Date();
                    var formattedDate = currentDate.toISOString().split('T')[0]; // Format as YYYY-MM-DD
                return 'ASA_Merit-Demerit_Report_' + formattedDate;;
        }
    }

        ],
        responsive: true,
        deferRender: true,
        scrollX: true,
        scrollCollapse: true,
        fixedColumns: true  ,
        "order": [[1, "desc"]],  
    });
  });

//////////////////----update radio button value in merit demerit --//////////////////
function updatePoints(level, points) {
    document.getElementById('hiddenSeverity').value = level;
    document.getElementById('hiddenPoints').value = points;

    document.getElementById('pointsDisplay1').innerText = `(${level}.00) points`;
    document.getElementById('pointsDisplay2').innerText = `(${points}.00) amount`;
}

////////////////////////////////////////////-clickable row-//////////////////////////////

$(document).ready(function () {
    $(".clickable-row").click(function () {
        window.location = $(this).data("href");
    });
});

///////////////////////////////////////-fetch data-//////////////////////////////////
$(document).ready(function () {

    $(".clickable-row").click(function () {
        var recordId = $(this).data("type");

        // Fetch data using AJAX
        $.ajax({
            url: "{{ route('tab-point-system.edit-merit-demerit') }}",
            type: "GET",
            data: { id: recordId },
            success: function (data) {
                // Handle the fetched data, you can display it in a modal or wherever you want
                console.log(data);
            },
            error: function () {
                console.log("Error fetching data");
            }
        });
    });
});

////////////////////////////////////////-disable form-//////////////////////////////////////////////////
document.addEventListener("DOMContentLoaded", function () {
    // Disable form elements
    var formElements = document.querySelectorAll('#editform input, #editform select, #editform textarea');
    formElements.forEach(function (element) {
        element.setAttribute('disabled', true);
    });

    // Enable the form on "Edit" button click
    var editMeritButton = document.getElementById('edit-merit');
    
    if (editMeritButton) {
        editMeritButton.addEventListener('click', function () {
            formElements.forEach(function (element) {
                element.removeAttribute('disabled');
            });
            document.getElementById('save-merit').removeAttribute('disabled');
            this.setAttribute('disabled', true); // Disable the "Edit" button
        });
    }
});

//////////////////////////////////////show engineers////////////////////////////////
$(document).ready(function () {
    // Initialize Select2 for the engineers dropdown
    $('#engineers').select2({
        width: '100%',
        // minimumInputLength: 1, // Minimum characters to start searching
        tags: true, // Allow custom values not available in the dropdown
        ajax: {
            url: '/tab-activity/create-activity/getEngineers',
            dataType: 'json',
            delay: 250, // Delay in milliseconds before making the request
            data: function (params) {
                return {
                    term: params.term, // Pass the search term to the server
                };
            },
            processResults: function (data) {
                return {
                    results: $.map(data.data, function (item) {
                        return {
                            id: item,
                            text: item
                        };
                    })
                };
            }
        },
  
    });
  });
