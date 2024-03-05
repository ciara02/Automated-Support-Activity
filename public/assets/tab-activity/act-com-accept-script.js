$(document).ready(function () {
    $('#activity-accept-table').DataTable({
        dom: 'Bfrtip',
        buttons: [{
            text: '<span>Excel</span>',
            extend: 'excel',
            className: 'link-excel btn btn-success'
        }],
        responsive: true,
        deferRender: true,
        scrollCollapse: true,
        fixedColumns: true,
    });
});

// Get Engineer
$(document).ready(function () {
    $('#engineername').select2({
        width: '100%',
        multiple: true,
        tags: true,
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
        }
    });
});


// /////////////////////// -- Clickable Datatable -- //////////////////////


$(document).ready(function () {
    // $('#project-table').DataTable();

    $('#activity-accept-table tbody').on('click', 'tr', function () {
        // Get the column data
        var Date = $(this).find('td:eq(0)').text();
        var engr = $(this).find('td:eq(1)').text();
        var Ref_No = $(this).find('td:eq(2)').text();
        var activ_details = $(this).find('td:eq(3)').text();
        var Reseller = $(this).find('td:eq(4)').text();
        var End_User = $(this).find('td:eq(5)').text();


        // Populate the modal with the captured project code and name
        $('#date').val(Date);
        $('#engineer').val(engr);
        $('#refno').val(Ref_No);
        $('#activity_details').val(activ_details);
        $('#reseller').val(Reseller);
        $('#end_user').val(End_User);

        // Activate the modal
        $('#edit_datatable_row').modal('show');
    });
});