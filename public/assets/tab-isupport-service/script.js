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

    // ENGINEER SELECTION
    // Initialize Select2 for the engineers dropdown
    $('#engineers').select2({
        width: '100%',
        multiple: true,
        // minimumInputLength: 1, // Minimum characters to start searching
        tags: true, // Allow custom values not available in the dropdown
        ajax: {
            url: '/tab-isupport-service/create/implementation/getEngineers',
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