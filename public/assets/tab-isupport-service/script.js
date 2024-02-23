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
    $('#engineers').select2({
        width: '100%',
        multiple: true,

        tags: true, 
        ajax: {
            url: '/tab-isupport-service/create/implementation/getEngineers',
            dataType: 'json',
            delay: 250,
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